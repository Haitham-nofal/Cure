<?php

namespace App\Http\Controllers\Api\BookingControllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\RateBookingRequest;
use App\Http\Resources\BookingResources\BookingRateResource;
use App\Models\Booking;
use App\Services\BookingServicies\FeedbackService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class BookingFeedBackController extends Controller
{
    use AuthorizesRequests;
    public function __construct(protected FeedbackService $feedbackservice)
    {
        
    }
      public function feedback(RateBookingRequest $request, Booking $booking)
    {
        
        $this->authorize('feedback', $booking);
        $feedback = $this->feedbackservice->createFeedback($booking, $request->validated());



        return response()->json(['message' => 'feedback created successfully', 'data' => new BookingRateResource($feedback)], 201);
    }
}
