<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
<<<<<<< HEAD
    /**
     * The current password being used by the factory.
     */
=======
    protected $model = User::class;

>>>>>>> migrations
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
<<<<<<< HEAD
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
=======
            'phone' => fake()->unique()->e164PhoneNumber(),
            'password_hash' => static::$password ??= Hash::make('password123'),
            'birth_date' => fake()->date('Y-m-d', '-20 years'),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'country' => fake()->country(),
            'language' => 'en',
            'profile_image' => fake()->imageUrl(300, 300, 'people'),
            'role' => 'patient',
>>>>>>> migrations
            'remember_token' => Str::random(10),
        ];
    }

<<<<<<< HEAD
    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
=======
    public function doctor(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'doctor',
        ]);
    }

    public function patient(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'patient',
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
>>>>>>> migrations
        ]);
    }
}
