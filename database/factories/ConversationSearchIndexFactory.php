<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\ConversationSearchIndex;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ConversationSearchIndex>
 */
class ConversationSearchIndexFactory extends Factory
{
    protected $model = ConversationSearchIndex::class;

    public function definition(): array
    {
        return [
            'conversation_id' => Conversation::factory(),
            'user_id' => User::factory(),
            'search_term' => fake()->word(),
        ];
    }
}
