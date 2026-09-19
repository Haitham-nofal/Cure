<?php

namespace App\Services\BookingServicies;

use App\Models\Booking;
use Illuminate\Validation\ValidationException;

class FeedbackService
{

    public function createFeedback(Booking $booking, array $data)
    {

        if ($booking->status !== 'completed') {
            throw ValidationException::withMessages([
                'booking' => 'Feedback can only be submitted for completed bookings.',
            ]);
        }
        if ($booking->rating()->exists()) {
            throw ValidationException::withMessages([
                'booking' => 'Feedback has already been submitted for this booking.',
            ]);
        }
       return $booking->rating()->create([
            'booking_id'=>$booking->id,
            'doctor_id'=>$booking->doctor_id,
            'patient_id'=>$booking->patient_id,
            'rating'=>$data['rating'],
            'comment'=>$data['comment'] ?? null,
        ]);
    }
    
}
