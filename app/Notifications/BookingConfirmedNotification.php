<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BookingConfirmedNotification extends Notification
{
    use Queueable;


    public function __construct(
        public Booking $booking
    ) {
    }

    /**
     * Get the notification delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'تم تأكيد الحجز',
            'message' => 'تم تأكيد حجزك بنجاح.',
            'type' => 'booking_confirmed',
            'booking_id' => $this->booking->id,
        ];
    }

 
}