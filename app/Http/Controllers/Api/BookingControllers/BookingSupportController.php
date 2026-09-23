<?php

namespace App\Http\Controllers\Api\BookingControllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\BookingSupportRequest;
use App\Http\Resources\BookingResources\SupportTicketResource;
use App\Models\Booking;
use App\Services\BookingServicies\BookingSupportService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class BookingSupportController extends Controller
{
    public function __construct(protected BookingSupportService $booking_support)
    {
        
    }
    use AuthorizesRequests;
    public function support(BookingSupportRequest $request,Booking $booking){
    $this->authorize('support',$booking);
   $ticket= $this->booking_support->createTicket($booking,$request->validated());
       return response()->json([
        'message' => 'Support ticket created successfully',
        'data' => new SupportTicketResource($ticket),
    ], 201);

    }
}
