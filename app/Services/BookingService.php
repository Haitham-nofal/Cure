<?php

namespace App\Services;

use App\Exceptions\SlotAlreadyBookedException;
use App\Exceptions\SlotInPastException;
use App\Exceptions\SlotNotBelongToDoctorException;
use App\Models\Availability;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function createBooking(
        User $patient,
        string $doctorId,
        string $slotId,
        string $consultationType = 'in_person'
    ): Booking {
        return DB::transaction(function () use ($patient, $doctorId, $slotId, $consultationType): Booking {
            $doctor = Doctor::findOrFail($doctorId);

            $slot = Availability::where('id', $slotId)
                ->where('doctor_id', $doctorId)
                ->lockForUpdate()
                ->first();

            if (! $slot) {
                throw new SlotNotBelongToDoctorException('Selected time slot does not belong to this doctor.');
            }

            if ($slot->is_booked) {
                throw new SlotAlreadyBookedException('This time slot is already booked.');
            }
            $slotDateTime = Carbon::parse($slot->date->format('Y-m-d').' '.$slot->start_time);

            if ($slotDateTime->isPast()) {
                throw new SlotInPastException('Cannot book a time slot in the past.');
            }

            $slot->update([
                'is_booked' => true,
            ]);
            

            return Booking::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'slot_id' => $slot->id,
                'consultation_type' => $consultationType,
                'date' => $slot->date,
                'time' => $slot->start_time,
                'status' => 'pending',
                'price' => $doctor->consultation_price,
                'payment_status' => 'unpaid',
            ]);
        });
    }
}
