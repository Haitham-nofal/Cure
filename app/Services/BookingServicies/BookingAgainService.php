<?php

namespace App\Services\BookingServicies;

use App\Models\Availability;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingAgainService
{

    public function BookAgain(Booking $booking, string $slot_id)
    {

      return  DB::transaction(function () use ($booking, $slot_id) {
            $slot = Availability::query()->whereKey($slot_id)->lockForUpdate()->firstOrFail();
            if ($slot->is_booked === true) {
                throw ValidationException::withMessages([
                    'slot_id' => 'This slot is no longer available.',
                ]);
            }
            if ($slot->doctor_id !== $booking->doctor_id) {
                throw ValidationException::withMessages([
                    'slot_id' => 'This slot does not belong to this doctor.',
                ]);
            }

            $slot->update([
                'is_booked' => true,
            ]);
            return Booking::query()->create([
                'patient_id' => $booking->patient_id,
                'doctor_id' => $booking->doctor_id,
                'slot_id'=>$slot->id,
                'consultation_type'=>$booking->consultation_type,
                'date'=>$slot->date,
                'time'=>$slot->start_time,
                'status'=>'pending',
                'price'=>$booking->price,
                'payment_status'=>'unpaid',
            ]);
        });
    }
}
