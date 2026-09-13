<?php

namespace Database\Factories;

use App\Models\Specialist;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Specialist>
 */
class SpecialistFactory extends Factory
{
    protected $model = Specialist::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Cardiologist',
                'Dermatologist',
                'Pediatrician',
                'Neurologist',
                'Orthopedic Surgeon',
                'Psychiatrist',
                'General Physician',
                'Ophthalmologist',
                'Dentist',
                'ENT Specialist',
            ]),
            'icone' => fake()->randomElement(['heart', 'activity', 'smile', 'eye', 'user-check', 'shield']),
        ];
    }
}
