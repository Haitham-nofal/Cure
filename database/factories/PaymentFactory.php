<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'amount' => fake()->randomFloat(2, 50, 200),
            'currency' => 'USD',
            'gateway' => 'stripe',
            'status' => 'success',
            'gateway_session_id' => 'cs_test_'.Str::random(24),
            'payment_method_id' => PaymentMethod::factory(),
            'gateway_payment_id' => 'pi_'.Str::random(24),
            'paid_at' => now(),
            'failed_at' => null,
            'metadata' => [
                'ip' => fake()->ipv4(),
                'card_country' => 'US',
            ],
        ];
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'failed',
            'paid_at' => null,
            'failed_at' => now(),
        ]);
    }
}
