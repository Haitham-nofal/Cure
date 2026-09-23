<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Notifications\BookingCancelledNotification;
use App\Notifications\BookingConfirmedNotification;
use App\Notifications\BookingReminderNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use RuntimeException;

class SendBookingNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int|string $bookingId,
        public string $type
    ) {
    }

    public function handle(): void
    {
        $booking = Booking::find($this->bookingId);

        if (!$booking) {
            throw new RuntimeException(
                "Booking {$this->bookingId} not found."
            );
        }

        $user = $booking->patient;

        if (!$user) {
            throw new RuntimeException(
                "Patient not found for booking {$this->bookingId}."
            );
        }


        match ($this->type) {
            'confirmed' => $user->notify(
                new BookingConfirmedNotification($booking)
            ),

            'cancelled' => $user->notify(
                new BookingCancelledNotification($booking)
            ),

            'reminder' => $user->notify(
                new BookingReminderNotification($booking)
            ),
        };
    }
}