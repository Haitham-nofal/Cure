<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patient = User::where('email', 'patient@cure.com')->first();

        if (! $patient) {
            return;
        }

        $notifications = [
            [
                'type' => 'booking_confirmed',
                'title' => 'Consultation Confirmed',
                'body' => 'Your upcoming video consultation has been successfully confirmed.',
                'is_read' => true,
            ],
            [
                'type' => 'payment_success',
                'title' => 'Payment Successful',
                'body' => 'Your receipt for consultation booking is ready to download.',
                'is_read' => false,
            ],
            [
                'type' => 'reminder',
                'title' => 'Appointment in 1 Hour',
                'body' => 'Please get ready and check your audio/video device before the session.',
                'is_read' => false,
            ],
        ];

        foreach ($notifications as $notification) {
            Notification::create([
                'user_id' => $patient->id,
                'type' => $notification['type'],
                'title' => $notification['title'],
                'body' => $notification['body'],
                'is_read' => $notification['is_read'],
            ]);
        }
    }
}
