<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    protected $model = Faq::class;

    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(['general', 'booking', 'payment', 'doctor', 'account']),
            'question' => fake()->sentence(6).'?',
            'answer' => fake()->paragraph(3),
        ];
    }
}
