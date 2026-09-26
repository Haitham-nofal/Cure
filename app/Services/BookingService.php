<?php

namespace App\Services;

use App\enum\BookingStatus;
use App\Exceptions\SlotAlreadyBookedException;
use App\Exceptions\SlotInPastException;
use App\Exceptions\SlotNotBelongToDoctorException;
use App\Interfaces\PaymentGatewayInterface;
use App\Models\Availability;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\User;
use App\Notifications\BookingRejectedNotification;
use Carbon\Carbon;
use App\Notifications\NewBookingNotification;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function __construct(
        protected PaymentGatewayInterface $paymentGateway // <--- حقن الـ Gateway
    ) {}

public function createBooking(
        User $patient,
        string $doctorId,
        string $slotId,
        string $consultationType = 'in_person'
    ): Booking {
        // 1. لازم نحفظ الناتج هنا في متغير $booking
        $booking = DB::transaction(function () use ($patient, $doctorId, $slotId, $consultationType): Booking {
            $doctor = Doctor::findOrFail($doctorId);

            $slot = Availability::where('id', $slotId)
                ->where('doctor_id', $doctorId)
                ->lockForUpdate()
                ->first();

            if (! $slot) {
                throw new SlotNotBelongToDoctorException('Selected time slot does not belong to this doctor.');
            }

            $hasActiveBooking = Booking::where('slot_id', $slot->id)
                ->whereNotIn('status', [BookingStatus::REJECTED, BookingStatus::CANCELLED])
                ->exists();

            if ($slot->is_booked || $hasActiveBooking) {
                throw new SlotAlreadyBookedException('This time slot is already booked.');
            }
            $slotDateTime = Carbon::parse($slot->date->format('Y-m-d').' '.$slot->start_time);

            if ($slotDateTime->isPast()) {
                throw new SlotInPastException('Cannot book a time slot in the past.');
            }

            $slot->update([
                'is_booked' => true,
            ]);

            $existingBooking = Booking::where('slot_id', $slot->id)->first();

            if ($existingBooking) {
                $existingBooking->update([
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'consultation_type' => $consultationType,
                    'date' => $slot->date,
                    'time' => $slot->start_time,
                    'status' => BookingStatus::PENDING,
                    'price' => $doctor->consultation_price,
                    'payment_status' => 'unpaid',
                    'cancelled_by' => null,
                    'cancel_reason' => null,
                ]);

                return $existingBooking;
            }

            return Booking::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'slot_id' => $slot->id,
                'consultation_type' => $consultationType,
                'date' => $slot->date,
                'time' => $slot->start_time,
                'status' => BookingStatus::PENDING,
                'price' => $doctor->consultation_price,
                'payment_status' => 'unpaid',
            ]);
        }); // <--- قفلة الترانزكشن هنا

        // 2. دلوقتي $booking بقى معرّف وموجود، نقدر نبعت الإشعار بأمان تام
        if ($booking->doctor && $booking->doctor->user) {
            $booking->doctor->user->notify(new NewBookingNotification($booking));
        }

        // 3. نرجع الحجز في النهاية
        return $booking;
    }

    public function reject(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {

            // 1. Reject booking
            $booking->update([
                'status' => BookingStatus::REJECTED,
            ]);

            if ($booking->payment_status === 'paid') {
                $this->paymentGateway->refundPayment($booking);
            }
            // 3. Release slot
            $booking->slot->update([
                'is_booked' => false,
            ]);

            // 4. Notify patient
            $booking->patient->notify(
                new BookingRejectedNotification($booking)
            );
        });
    }
}
