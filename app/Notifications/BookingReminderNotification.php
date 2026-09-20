<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BookingReminderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Booking $booking
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'تذكير بموعد الحجز',
            'message' => 'لديك حجز بعد ساعة.',
            'type' => 'booking_reminder',
            'booking_id' => $this->booking->id,
        ];
    }
}