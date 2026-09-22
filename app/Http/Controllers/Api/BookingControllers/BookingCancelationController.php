<?php

namespace App\Http\Controllers\Api\BookingControllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\CancelBookingRequest;
use App\Http\Resources\BookingResources\BookingDetailsResource;
use App\Models\Booking;
use App\Services\BookingServicies\BookingCancelService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class BookingCancelationController extends Controller
{
    use AuthorizesRequests;
    public function __construct(protected BookingCancelService $booking_cancel)
    { 
    } 



      public function cancel(CancelBookingRequest $request, Booking $booking)
    {
        $this->authorize('cancel', $booking);
        $booking = $this->booking_cancel->cancel($booking, $request->validated()["cancel_reason"]);
        $booking->load(["doctor.specialist", "patient", "doctor.user"]);

        return response()->json(['message' => 'booking canceled successfully', 'data' => new BookingDetailsResource($booking)]);
    }
    }

   

