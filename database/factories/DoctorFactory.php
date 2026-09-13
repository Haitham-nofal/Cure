<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Specialist;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Doctor>
 */
class DoctorFactory extends Factory
{
    protected $model = Doctor::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->doctor(),
            'specialist_id' => Specialist::factory(),
            'about' => fake()->paragraphs(2, true),
            'experience' => fake()->numberBetween(3, 25).' years of medical experience',
            'education' => fake()->randomElement([
                'MBBS, MD - Harvard Medical School',
                'MD, PhD - Johns Hopkins University',
                'MBBS, MS - Oxford University Medical Sciences',
                'MD - Stanford University School of Medicine',
            ]),
            'certificates' => 'Board Certified, Medical License #'.fake()->numberBetween(100000, 999999),
            'languages' => 'English, Spanish, Arabic',
            'consultation_price' => fake()->randomFloat(2, 40, 250),
            'latitude' => fake()->latitude(24.0, 32.0),
            'longitude' => fake()->longitude(30.0, 36.0),
            'opening_hours' => 'Mon-Fri 09:00 AM - 05:00 PM',
            'rating_avg' => fake()->randomFloat(2, 3.5, 5.0),
            'ratings_count' => fake()->numberBetween(5, 120),
        ];
    }
}
