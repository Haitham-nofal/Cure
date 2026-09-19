<?php

namespace App\Services\BookingServicies;

use App\Models\Availability;
use Illuminate\Validation\ValidationException;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class BookingCancelService
{
    public function cancel(Booking $booking, string $reason)
    {
       return DB::transaction(function () use ($booking, $reason) {
            $booking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrfail();
            if (! in_array($booking->status, ['pending', 'confirmed', 'rescheduled'],true)) {
                throw ValidationException::withMessages(["booking" => 'unable to cancel this booking']);
            }
            $slot = Availability::query()->whereKey($booking->slot_id)->lockForUpdate()->firstOrfail();
            $booking->update([
                'status'=>'canceled',
                'cancelled_by' => 'patient',
                'cancel_reason' => $reason
            ]);
            $slot->update(['is_booked'=>false]);
            return $booking->fresh();
        });
    }
}
