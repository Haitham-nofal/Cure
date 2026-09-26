<?php

namespace App\Notifications;

use App\Filament\Doctor\Resources\Bookings\BookingResource;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewBookingNotification extends Notification
{
    use Queueable;

    public $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

  public function toDatabase($notifiable): array
    {
        return FilamentNotification::make()
            ->title('حجز موعد جديد 🔔')
            ->body("قام المريض بحجز موعد جديد.")
            ->getDatabaseMessage();
    }
}
