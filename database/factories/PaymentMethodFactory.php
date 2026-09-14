<?php

namespace Database\Factories;

use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PaymentMethod>
 */
class PaymentMethodFactory extends Factory
{
    protected $model = PaymentMethod::class;

    public function definition(): array
    {
        return [
            'patient_id' => User::factory()->patient(),
            'card_token' => 'tok_'.Str::random(24),
            'brand' => fake()->randomElement(['visa', 'mastercard', 'amex']),
            'last4' => (string) fake()->numberBetween(1000, 9999),
            'is_default' => false,
        ];
    }

    public function default(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_default' => true,
        ]);
    }
}
