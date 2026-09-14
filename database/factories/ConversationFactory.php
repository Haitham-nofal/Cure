<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Conversation>
 */
class ConversationFactory extends Factory
{
    protected $model = Conversation::class;

    public function definition(): array
    {
        return [
            'patient_id' => User::factory()->patient(),
            'doctor_id' => Doctor::factory(),
            'last_message_id' => null,
            'last_message_at' => now(),
            'patient_unread_count' => 0,
            'doctor_unread_count' => 0,
            'is_deleted_by_patient' => false,
            'is_deleted_by_doctor' => false,
        ];
    }
}
