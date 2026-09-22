<?php

namespace App\Http\Controllers\Api\BookingControllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\BookRescheduleRequest;
use App\Http\Resources\BookingResources\BookingAgainResource;
use App\Models\Booking;
use App\Services\BookingServicies\BookingRescheduleService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class BookinRescheduleController extends Controller
{
    use AuthorizesRequests;
    public function __construct(protected BookingRescheduleService $booking_reschedule)
    {
        
    }
       public function reschedule(BookRescheduleRequest $request,Booking $booking){
        $this->authorize('reschedule',$booking);
        $newBooking=$this->booking_reschedule->rescheduleService($booking,$request->validated()['slot_id']);

        return response()->json(['message'=>'booking rescheduled successfully','data'=> new BookingAgainResource($newBooking)]);


    }
}
