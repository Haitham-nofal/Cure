<?php

namespace Database\Factories;

use App\Models\Otp;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Otp>
 */
class OtpFactory extends Factory
{
    protected $model = Otp::class;

    public function definition(): array
    {
        return [
            'phone' => fake()->e164PhoneNumber(),
            'code' => (string) fake()->numberBetween(100000, 999999),
            'type' => fake()->randomElement(['login', 'register', 'reset_password']),
            'expires_at' => now()->addMinutes(10),
            'attempts_count' => 0,
            'is_used' => false,
            'verified_at' => null,
        ];
    }

    public function used(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_used' => true,
            'verified_at' => now(),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'expires_at' => now()->subMinutes(15),
        ]);
    }
}
