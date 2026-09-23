<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingConfirmedNotification extends Notification
{
    use Queueable;


    public function __construct(
        public Booking $booking
    ) {}

    // 2. إضافة قناة الـ mail للـ Database
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    // 3. إضافة رسالة الإيميل
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Booking Confirmed')
            ->greeting("Hello {$notifiable->name},")
            ->line('Great news! Your booking appointment has been confirmed by the doctor.')
            ->line("Appointment Date: {$this->booking->date->format('Y-m-d')} at {$this->booking->time}")
            ->line('Thank you for choosing Cure.');
    }

    // 4. رسالة الـ Database
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'تم تأكيد الحجز',
            'message' => 'تم تأكيد حجزك بنجاح من قبل الطبيب.',
            'booking_id' => $this->booking->id,
        ];
    }
}
