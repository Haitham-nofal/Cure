<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    protected $model = Message::class;

    public function definition(): array
    {
        return [
            'conversation_id' => Conversation::factory(),
            'sender_id' => User::factory(),
            'receiver_id' => User::factory(),
            'type' => 'text',
            'content' => fake()->sentence(8),
            'media_url' => null,
            'media_duration' => null,
            'file_name' => null,
            'file_size' => null,
            'status' => 'sent',
            'is_deleted_by_sender' => false,
            'is_deleted_by_receiver' => false,
            'delivered_at' => now(),
            'seen_at' => null,
        ];
    }

    public function image(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'image',
            'content' => null,
            'media_url' => fake()->imageUrl(800, 600, 'medical'),
            'file_name' => 'scan_xray.jpg',
            'file_size' => fake()->numberBetween(100000, 2000000),
        ]);
    }

    public function voice(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'voice',
            'content' => null,
            'media_url' => 'https://example.com/audio/voice_note.mp3',
            'media_duration' => fake()->numberBetween(5, 120),
            'file_name' => 'voice_note.mp3',
            'file_size' => fake()->numberBetween(50000, 500000),
        ]);
    }
}
