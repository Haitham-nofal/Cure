<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserOnlineStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('Password123!');

        // 1. Admin account
        $admin = User::firstOrCreate(
            ['email' => 'admin@cure.com'],
            [
                'name' => 'System Admin',
                'phone' => '+10000000000',
                'password_hash' => $password,
                'birth_date' => '1985-01-15',
                'gender' => 'male',
                'country' => 'United States',
                'language' => 'en',
                'profile_image' => 'https://ui-avatars.com/api/?name=System+Admin&background=0D8ABC&color=fff',
                'role' => 'admin',
            ]
        );

        // 2. Demo Patient
        $patient = User::firstOrCreate(
            ['email' => 'patient@cure.com'],
            [
                'name' => 'Sarah Johnson',
                'phone' => '+10000000001',
                'password_hash' => $password,
                'birth_date' => '1995-06-20',
                'gender' => 'female',
                'country' => 'United States',
                'language' => 'en',
                'profile_image' => 'https://ui-avatars.com/api/?name=Sarah+Johnson&background=10B981&color=fff',
                'role' => 'patient',
            ]
        );

        // Additional Patients
        User::factory()->count(10)->patient()->create()->each(function (User $user) {
            UserOnlineStatus::create([
                'user_id' => $user->id,
                'is_online' => (bool) rand(0, 1),
                'last_seen_at' => now()->subMinutes(rand(1, 180)),
                'socket_id' => Str::random(16),
            ]);
        });
    }
}
