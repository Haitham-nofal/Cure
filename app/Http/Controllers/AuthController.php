<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteAccountRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResendRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Models\RefreshToken;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function __construct(
        protected OtpService $otpService
    ) {}

    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        if (! $this->otpService->send($user->phone, 'register')) {
            abort(500, 'Failed to send OTP via WhatsApp.');
        }

        return $this->success([], 'OTP sent successfully', 201);
    }

    public function verifyRegister(VerifyOtpRequest $request)
    {
        $validated = $request->validated();

        $user = User::where('phone', $validated['phone'])->firstOrFail();

        if (! $this->otpService->verify($validated['phone'], 'register', $validated['code']) || $validated['type'] !== 'register') {
            return $this->error([], 'Your OTP is not valid', 422);
        }
        $user->update(['is_active' => true]);

        return $this->success([], 'Account verified successfully, please login.', 200);
    }

    public function login(LoginRequest $request)
    {
        $validated = $request->validated();

        if (! $this->otpService->send($validated['phone'], 'login')) {
            abort(500, 'Failed to send OTP via WhatsApp.');
        }

        return $this->success([], 'OTP sent successfully', 200);
    }

    public function verifyLogin(VerifyOtpRequest $request)
    {
        $validated = $request->validated();

        $user = User::where('phone', $validated['phone'])->firstOrFail();

        if (! $this->otpService->verify($validated['phone'], 'login', $validated['code']) || $validated['type'] !== 'login') {
            return $this->error([], 'Your OTP is not valid', 422);
        }

        $user->update(['is_active' => true]);

        $refresh_token = DB::transaction(function () use ($user) {

            $refresh_token = RefreshToken::generateToken();

            $user->refreshTokens()->create([
                'token' => $refresh_token['hash'],
                'expires_at' => now()->addDays(config('jwt.refresh_token_ttl_days')),
            ]);

            return $refresh_token;
        });

        $token = auth('api')->login($user);

        return $this->success([
            'token_type' => 'Bearer',
            'access_token' => $token,
            'access_token_expires_at' => now()->addMinutes(config('jwt.ttl'))->toISOString(),
            'raw_refresh_token' => $refresh_token['raw'],
            'refresh_token_expires_at' => now()->addDays(config('jwt.refresh_token_ttl_days'))->toISOString(),
        ], 'Logged in successfully.', 200);
    }

    public function resend(ResendRequest $request)
    {
        $validated = $request->validated();

        $response = $this->otpService->resend($validated['phone'], $validated['type']);

        if (! $response['success']) {
            if (isset($response['wait_minutes'])) {
                return $this->error([], "Please wait {$response['wait_minutes']} minute(s) before trying again.", 429);
            }

            abort(500, 'Failed to send OTP via WhatsApp.');
        }

        return $this->success([
            'resend_available_at' => $response['otp']->resend_available_at,
        ], 'OTP sent successfully', 200);
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $validated = $request->validated();

        if (! $this->otpService->send($validated['phone'], 'reset-password')) {
            abort(500, 'Failed to send OTP via WhatsApp.');
        }

        return $this->success([], 'OTP sent successfully', 200);
    }

    public function verifyResetOtp(VerifyOtpRequest $request)
    {
        $validated = $request->validated();

        if (! $this->otpService->verify($validated['phone'], $validated['type'], $validated['code'])) {
            return $this->error([], 'Your OTP is not valid', 422);
        }

        $resetToken = Str::random(64);
        Cache::put("password_reset_{$resetToken}", $validated['phone'], now()->addMinutes(15));

        return $this->success([
            'reset_token' => $resetToken,
        ], 'Your OTP was verified', 200);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $validated = $request->validated();

        $cachedPhone = Cache::pull("password_reset_{$validated['reset_token']}");

        if (! $cachedPhone || $cachedPhone !== $validated['phone']) {
            return $this->error([], 'Invalid or expired password reset token.', 422);
        }

        $user = User::where('phone', $validated['phone'])->firstOrFail();

        DB::transaction(function () use ($user, $validated) {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);

            $user->refreshTokens()->delete();
        });

        return $this->success([], 'Password reset successfully', 200);
    }

    public function logout(Request $request)
    {
        $rawRefreshToken = $request->input('refresh_token');

        if ($rawRefreshToken) {
            RefreshToken::findByRawToken($rawRefreshToken)?->delete();
        }

        auth('api')->logout();

        return $this->success([], 'Logged out successfully.', 200);
    }

    public function refresh(Request $request)
    {
        $rawRefreshToken = $request->input('refresh_token');

        if (! $rawRefreshToken) {
            return $this->error([], 'Please send the raw refresh token.', 422);
        }

        $refreshToken = RefreshToken::findByRawToken($rawRefreshToken);

        if (! $refreshToken || $refreshToken->isExpired()) {
            return $this->error([], 'Invalid or expired refresh token.', 401);
        }

        $user = $refreshToken->user;

        ['token' => $token, 'new_refresh_token' => $newRefreshToken] = DB::transaction(function () use ($refreshToken, $user) {

            $new = RefreshToken::generateToken();

            $refreshToken->token = $new['hash'];
            $refreshToken->save();

            return ['token' => auth('api')->login($user), 'new_refresh_token' => $new];
        });

        return $this->success([
            'token_type' => 'Bearer',
            'access_token' => $token,
            'access_token_expires_at' => now()->addMinutes(config('jwt.ttl'))->toISOString(),
            'raw_refresh_token' => $newRefreshToken['raw'],
            'refresh_token_expires_at' => now()->addDays(config('jwt.refresh_token_ttl_days'))->toISOString(),
        ], 'Token refreshed successfully.', 200);
    }

    public function requestDeletion(DeleteAccountRequest $request)
    {
        $validated = $request->validated();

        if (! $this->otpService->send($validated['phone'], 'delete-account')) {
            abort(500, 'Failed to send OTP via WhatsApp.');
        }

        return $this->success([], 'OTP sent successfully', 201);
    }
}
