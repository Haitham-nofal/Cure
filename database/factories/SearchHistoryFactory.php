<?php

namespace Database\Factories;

use App\Models\SearchHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SearchHistory>
 */
class SearchHistoryFactory extends Factory
{
    protected $model = SearchHistory::class;

    public function definition(): array
    {
        return [
            'patient_id' => User::factory()->patient(),
            'keyword' => fake()->randomElement(['Cardiology', 'Dermatologist in Cairo', 'Pediatric consult', 'Skin rash doctor', 'Dentist nearby']),
            'filters' => [
                'specialist' => fake()->randomElement(['Cardiologist', 'Dermatologist']),
                'price_max' => fake()->numberBetween(100, 300),
                'min_rating' => 4,
            ],
        ];
    }
}
