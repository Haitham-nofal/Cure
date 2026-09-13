<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paidBookings = Booking::where('payment_status', 'paid')->get();

        foreach ($paidBookings as $booking) {
            $paymentMethod = PaymentMethod::where('patient_id', $booking->patient_id)->first();

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $booking->price,
                'currency' => 'USD',
                'gateway' => 'stripe',
                'status' => 'success',
                'gateway_session_id' => 'cs_test_'.Str::random(24),
                'payment_method_id' => $paymentMethod?->id,
                'gateway_payment_id' => 'pi_'.Str::random(24),
                'paid_at' => now(),
                'failed_at' => null,
                'metadata' => [
                    'consultation_type' => $booking->consultation_type,
                    'patient_name' => $booking->patient->name,
                ],
            ]);
        }
    }
}
