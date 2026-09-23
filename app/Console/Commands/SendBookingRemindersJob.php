<?php

namespace App\Console\Commands;

use App\Jobs\SendBookingNotificationJob;
use App\Models\Booking;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendBookingRemindersJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $from = now()->addMinutes(59);
        $to = now()->addMinutes(61);

       Booking::query()
    ->where('status', 'confirmed')
    ->whereNull('reminder_sent_at')
    ->whereBetween('scheduled_at', [$from, $to])
    ->each(function (Booking $booking) {

        SendBookingNotificationJob::dispatch(
            $booking->id,
            'reminder'
        );

        $booking->update([
            'reminder_sent_at' => now(),
        ]);
    });
    }
}