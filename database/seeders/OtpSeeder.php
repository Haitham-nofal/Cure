<?php

namespace Database\Seeders;

use App\Models\Otp;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OtpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $phone = OtpService::TEST_PHONE;
        $code = OtpService::TEST_CODE;
        $password = 'humavolve';

        User::updateOrCreate(
            ['phone' => $phone],
            [
                'name' => 'Frontend Test User',
                'email' => 'test@cure.com',
                'password' => Hash::make($password),
                'birth_date' => '2000-01-01',
                'gender' => 'male',
                'country' => 'Yemen',
                'language' => 'ar',
                'role' => 'patient',
                'is_active' => true,
            ]
        );

        Otp::where('phone', $phone)->delete();

        $types = ['login', 'register', 'reset-password', 'delete-account'];
        $countPerType = 50;

        $otps = [];
        foreach ($types as $type) {
            for ($i = 0; $i < $countPerType; $i++) {
                $otps[] = [
                    'id' => (string) Str::uuid(),
                    'phone' => $phone,
                    'code' => $code,
                    'type' => $type,
                    'expires_at' => now()->addYears(5),
                    'attempts_count' => 0,
                    'resend_count' => 0,
                    'resend_available_at' => now()->subMinute(),
                    'verified_at' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        foreach (array_chunk($otps, 100) as $chunk) {
            Otp::insert($chunk);
        }
    }
}
