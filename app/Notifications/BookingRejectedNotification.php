<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingRejectedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Booking $booking
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Booking Rejected & Payment Refunded')
            ->greeting("Hello {$notifiable->name},")
            ->line('We regret to inform you that your booking appointment has been rejected by the doctor.')
            ->line("Appointment Date: {$this->booking->date->format('Y-m-d')} at {$this->booking->time}")
            ->line('Your payment of $'.number_format($this->booking->price, 2).' has been fully refunded.')
            ->line('Thank you for using our service.');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Booking Rejected',
            'message' => 'Your booking has been rejected and your payment has been refunded.',
            'booking_id' => $this->booking->id,
        ];
    }
}
