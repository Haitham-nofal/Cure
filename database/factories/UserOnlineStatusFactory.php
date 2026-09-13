<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserOnlineStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<UserOnlineStatus>
 */
class UserOnlineStatusFactory extends Factory
{
    protected $model = UserOnlineStatus::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'is_online' => fake()->boolean(60),
            'last_seen_at' => now(),
            'socket_id' => Str::random(20),
        ];
    }
}
