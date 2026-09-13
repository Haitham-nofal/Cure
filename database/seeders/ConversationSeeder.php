<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\ConversationSearchIndex;
use App\Models\Doctor;
use App\Models\Message;
use App\Models\MessageStatusLog;
use App\Models\PushNotification;
use App\Models\TypingStatus;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConversationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patient = User::where('email', 'patient@cure.com')->first();
        $doctor = Doctor::with('user')->first();

        if (! $patient || ! $doctor) {
            return;
        }

        $conversation = Conversation::firstOrCreate(
            [
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
            ],
            [
                'last_message_at' => now(),
                'patient_unread_count' => 0,
                'doctor_unread_count' => 1,
                'is_deleted_by_patient' => false,
                'is_deleted_by_doctor' => false,
            ]
        );

        // Message 1 from Patient
        $msg1 = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $patient->id,
            'receiver_id' => $doctor->user_id,
            'type' => 'text',
            'content' => 'Hello Dr. Bennett, I have attached my latest ECG test reports for our upcoming consultation.',
            'status' => 'read',
            'delivered_at' => now()->subHours(2),
            'seen_at' => now()->subHours(1),
        ]);

        MessageStatusLog::create([
            'message_id' => $msg1->id,
            'status' => 'delivered',
            'changed_at' => now()->subHours(2),
        ]);

        MessageStatusLog::create([
            'message_id' => $msg1->id,
            'status' => 'read',
            'changed_at' => now()->subHours(1),
        ]);

        // Message 2 from Doctor
        $msg2 = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $doctor->user_id,
            'receiver_id' => $patient->id,
            'type' => 'text',
            'content' => 'Thank you Sarah. I reviewed your charts; everything looks stable. See you shortly in the video room.',
            'status' => 'delivered',
            'delivered_at' => now()->subMinutes(30),
            'seen_at' => null,
        ]);

        MessageStatusLog::create([
            'message_id' => $msg2->id,
            'status' => 'delivered',
            'changed_at' => now()->subMinutes(30),
        ]);

        // Link last message
        $conversation->update([
            'last_message_id' => $msg2->id,
            'last_message_at' => $msg2->created_at,
        ]);

        // Typing status
        TypingStatus::firstOrCreate(
            [
                'conversation_id' => $conversation->id,
                'user_id' => $patient->id,
            ],
            ['is_typing' => false]
        );

        // Push notification for message 2
        PushNotification::create([
            'user_id' => $patient->id,
            'message_id' => $msg2->id,
            'title' => 'New Message from Dr. Bennett',
            'body' => 'Thank you Sarah. I reviewed your charts...',
            'is_sent' => true,
            'sent_at' => now()->subMinutes(30),
        ]);

        // Search index entries
        ConversationSearchIndex::create([
            'conversation_id' => $conversation->id,
            'user_id' => $patient->id,
            'search_term' => 'ECG reports',
        ]);

        ConversationSearchIndex::create([
            'conversation_id' => $conversation->id,
            'user_id' => $doctor->user_id,
            'search_term' => 'Sarah Johnson charts',
        ]);
    }
}
