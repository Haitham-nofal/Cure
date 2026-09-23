<?php

namespace App\Services\BookingServicies;

use App\Models\Availability;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BookingRescheduleService
{
    public function rescheduleService(Booking $booking, string $slot_id)
    {
        return DB::transaction(function () use ($booking, $slot_id) {
            if (! in_array($booking->status, ['confirmed', 'pending'], true)) {
                throw new RuntimeException('unable to Reschedule this booking ');
            }
            if ($booking->slot_id === $slot_id) {
                throw new RuntimeException(
                    'The selected slot is already assigned to this booking.'
                );
            }
            $newSlot = Availability::query()->whereKey($slot_id)->lockForUpdate()->firstOrfail();

            if ($newSlot->is_booked === true) {
                throw new RuntimeException('this time is unavailabe');
            }
            if ($newSlot->doctor_id !== $booking->doctor_id) {
                throw new RuntimeException('not the doctor');
            }



            $newSlot->update(['is_booked' => true]);

            $oldSlot = Availability::query()->whereKey($booking->slot_id)->lockForUpdate()->firstOrfail();
            $oldSlot->update(['is_booked' => false]);
            $booking->update(['slot_id' => $newSlot->id, 'date' => $newSlot->date, 'time' => $newSlot->start_time]);

            return $booking->refresh();
        });
    }
}
