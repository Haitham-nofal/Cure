<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rating>
 */
class RatingFactory extends Factory
{
    protected $model = Rating::class;

    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'doctor_id' => Doctor::factory(),
            'patient_id' => User::factory()->patient(),
            'rating' => fake()->numberBetween(3, 5),
            'comment' => fake()->sentence(10),
        ];
    }
}
