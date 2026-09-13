<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = User::where('role', 'patient')->get();

        foreach ($patients as $patient) {
            PaymentMethod::firstOrCreate(
                [
                    'patient_id' => $patient->id,
                    'last4' => '4242',
                ],
                [
                    'card_token' => 'pm_'.Str::random(24),
                    'brand' => 'visa',
                    'is_default' => true,
                ]
            );
        }
    }
}
