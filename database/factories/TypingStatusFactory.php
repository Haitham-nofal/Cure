<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\TypingStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TypingStatus>
 */
class TypingStatusFactory extends Factory
{
    protected $model = TypingStatus::class;

    public function definition(): array
    {
        return [
            'conversation_id' => Conversation::factory(),
            'user_id' => User::factory(),
            'is_typing' => fake()->boolean(40),
        ];
    }
}
