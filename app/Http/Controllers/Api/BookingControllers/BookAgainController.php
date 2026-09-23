<?php

namespace App\Http\Controllers\Api\BookingControllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\BookAgainRequest;
use App\Http\Resources\BookingResources\BookingAgainResource;
use App\Models\Booking;
use App\Services\BookingServicies\BookingAgainService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class BookAgainController extends Controller
{
    use AuthorizesRequests;
    public function __construct(protected BookingAgainService $booking_again)
    {
        
    }

    
      public function bookAgain(BookAgainRequest $request , Booking $booking){
        $this->authorize('bookingAgain',$booking);
        $data =$request->validated();
        $newBooking=$this->booking_again->BookAgain($booking,$data['uuid']);
        $newBooking->load('patient','doctor.specialist','slot','doctor.user');


        return response()->json(['message'=>'booking created again successfully','data'=> new BookingAgainResource($newBooking)]);

    }
}
