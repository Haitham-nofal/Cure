<?php

namespace Database\Factories;

use App\Models\Message;
use App\Models\PushNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PushNotification>
 */
class PushNotificationFactory extends Factory
{
    protected $model = PushNotification::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'message_id' => Message::factory(),
            'title' => fake()->sentence(3),
            'body' => fake()->sentence(8),
            'is_sent' => true,
            'sent_at' => now(),
        ];
    }
}
