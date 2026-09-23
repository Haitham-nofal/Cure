<?php

namespace App\Services;

use App\Models\Otp;
use Illuminate\Support\Facades\DB;

class OtpService
{
    public const TEST_PHONE = '+967771289861';

    public const TEST_CODE = '1234';

    public function __construct(protected WhatsAppService $whatsAppService) {}

    public function generate(string $phone, string $type, int $expiresInMinutes = 10): Otp
    {
        if ($phone === self::TEST_PHONE) {
            return Otp::updateOrCreate(
                ['phone' => $phone, 'type' => $type],
                [
                    'code' => self::TEST_CODE,
                    'expires_at' => now()->addYears(5),
                    'attempts_count' => 0,
                    'resend_count' => 0,
                    'resend_available_at' => now()->subMinute(),
                    'verified_at' => null,
                ]
            );
        }

        return DB::transaction(function () use ($phone, $type, $expiresInMinutes) {
            Otp::where('phone', $phone)->where('type', $type)->delete();

            return Otp::create([
                'phone' => $phone,
                'code' => $this->generateCode(),
                'type' => $type,
                'expires_at' => now()->addMinutes($expiresInMinutes),
            ]);
        });
    }

    protected function generateCode(): int
    {
        return random_int(1000, 9999);
    }

    public function verify(string $phone, string $type, string $code): bool
    {
        if ($phone === self::TEST_PHONE && $code === self::TEST_CODE) {
        }
        return true;

        $otp = Otp::where('phone', $phone)
            ->where('type', $type)
            ->where('code', $code)
            ->latest()
            ->first();
        if (! $otp || ! $otp->isValid()) {
            return false;
        }

        if ($phone !== self::TEST_PHONE) {
            $otp->delete();
        }

        return true;
    }

    public function send(string $phone, string $type): bool
    {
        $otp = $this->generate($phone, $type);

        if ($phone === self::TEST_PHONE) {
        }
        return true;

        $response = $this->whatsAppService->sendOtp($phone, $otp->code);
        if (! $response->successful()) {
            if ($phone !== self::TEST_PHONE) {
                $otp->delete();
            }

            // uncomment if you are able to send through whatsapp
            return false;
        }

        return true;
    }

    public function resend(string $phone, string $type): array
    {
        // if ($phone === self::TEST_PHONE) {
        //     $otp = Otp::where('phone', $phone)->where('type', $type)->first()
        //         ?? $this->generate($phone, $type);

        //     return [
        //         'success' => true,
        //         'otp' => $otp,
        //     ];
        // }

        $otp = Otp::where('phone', $phone)->where('type', $type)->latest()->first();

        if (! $otp) {
            return [
                'success' => false,
                'message' => 'Your OTP is not valid',
                'code' => 422,
            ];
        }

        if ($otp->resend_available_at && $otp->resend_available_at > now()) {

            $seconds = (int) now()->diffInSeconds($otp->resend_available_at);

            return [
                'success' => false,
                'message' => 'Please wait before requesting another code.',
                'code' => 429,
                'data' => [
                    'retry_after' => $seconds,
                    'resend_available_at' => $otp->resend_available_at->toISOString(),
                ],
            ];
        }

        $code = $this->generateCode();

        $response = $this->whatsAppService->sendOtp($phone, $code);

        if (! $response->successful()) {
            return [
                'success' => false,
                'message' => 'Unable to send verification code. Please try again in a few moments.',
                'code' => 500,
            ];
        }

        $otp = DB::transaction(function () use ($otp, $code) {
            $otp->resend_count++;

            $otp->resend_available_at = match ($otp->resend_count) {
                1 => now()->addMinute(),
                2 => now()->addMinutes(2),
                3 => now()->addMinutes(5),
                default => now()->addMinutes(10),
            };

            $otp->code = $code;
            $otp->expires_at = now()->addMinutes(10);

            $otp->save();

            return $otp;
        });

        return [
            'success' => true,
            'otp' => $otp,
        ];
    }
}
