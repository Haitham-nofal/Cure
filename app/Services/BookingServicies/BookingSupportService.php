<?php

namespace App\Services\BookingServicies;

use App\Models\Booking;
use App\Models\SupportTicket;

class BookingSupportService
{

    public function createTicket(Booking $booking, array $data):SupportTicket
    {
        return SupportTicket::query()->create([
            'booking_id'=>$booking->id,
            'patient_id'=>$booking->patient_id,
            'subject'=>$data['subject'],
            'message'=>$data['message'],
            'status'=>'open',

        ]);
    }
}
