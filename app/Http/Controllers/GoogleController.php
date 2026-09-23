<?php

namespace App\Http\Controllers;

use App\Http\Requests\VerifyOtpRequest;
use App\Models\RefreshToken;
use App\Models\User;
use App\Services\OtpService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;

class GoogleController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected OtpService $otpService
    ) {}

    public function callback(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
        ]);

        try {

            $user = Socialite::driver('google')->userFromToken($validated['token']);
        } catch (\Exception $e) {

            return $this->error('Invalid Google token', 401);
        }

        $existingUser = User::where('email', $user->email)->first();

        if (! $existingUser || ! $existingUser->is_active) {
            $cacheToken = Str::random(64);

            Cache::put("google-user-{$cacheToken}", [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
            ], now()->addMinutes(20));

            return $this->success(
                [
                    'temp_token' => $cacheToken,
                ],
                'Success, Please enter your phone number',
                200
            );
        }

        $refresh_token = DB::transaction(function () use ($existingUser, $user) {

            if (! $existingUser->google_id) {
                $existingUser->update(['google_id' => $user->id]);
            }

            $refresh_token = RefreshToken::generateToken();

            $existingUser->refreshTokens()->create([
                'token' => $refresh_token['hash'],
                'expires_at' => now()->addDays(config('jwt.refresh_token_ttl_days')),
            ]);

            return $refresh_token;
        });

        $token = auth('api')->login($existingUser);

        return $this->success([
            'token_type' => 'Bearer',
            'access_token' => $token,
            'access_token_expires_at' => now()->addMinutes(config('jwt.ttl'))->toISOString(),
            'raw_refresh_token' => $refresh_token['raw'],
            'refresh_token_expires_at' => now()->addDays(config('jwt.refresh_token_ttl_days'))->toISOString(),
        ], 'Logged in successfully.', 200);
    }

    public function completeRegistraion(Request $request)
    {
      $validated = $request->validate([
            'temp_token' => ['required', 'string'],
            'phone' => ['required', 'string', 'unique:users,phone'],
          ]);
          
          $cacheUser = Cache::get("google-user-{$validated['temp_token']}");
          
          if (! $cacheUser) {
            return $this->error('Session expired. Please sign in with Google again.', 400);
          }
          
        if (! $this->otpService->send($validated['phone'], 'google-register')) {
            return $this->error([], 'Unable to send verification code. Please try again in a few moments.', 500);
        }

        User::updateOrCreate(
            [
                'email' => $cacheUser['email'],
            ],
            [
                'google_id' => $cacheUser['id'],
                'name' => $cacheUser['name'],
                'phone' => $validated['phone'],
                'profile_image' => $cacheUser['avatar'],
                'is_active' => false,
            ]
        );

        return $this->success([], 'OTP sent successfully', 201);
    }

    public function verify(VerifyOtpRequest $request)
    {
      $validated = $request->validated();
      
        $user = User::where('phone', $validated['phone'])->firstOrFail();

        if (! $this->otpService->verify($validated['phone'], 'google-register', $validated['code'])) {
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
}
