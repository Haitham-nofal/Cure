<?php

namespace Database\Factories;

use App\Models\Policy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Policy>
 */
class PolicyFactory extends Factory
{
    protected $model = Policy::class;

    public function definition(): array
    {
        return [
            'type' => fake()->randomElement(['privacy', 'terms']),
            'content' => fake()->paragraphs(4, true),
            'version' => 'v'.fake()->randomFloat(1, 1, 3),
        ];
    }
}
