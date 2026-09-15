<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CancelBookingRequest;
use App\Http\Requests\RateBookingRequest;
use App\Http\Resources\BookingDetailsResource;
use App\Http\Resources\BookingListRescource;
use App\Http\Resources\BookingRateResource;
use App\Models\Booking;
use App\Services\BookingCancelService;
use App\Services\FeedbackService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;



class BookingController extends Controller
{
    public function __construct(protected FeedbackService $feedbackService, protected BookingCancelService $booking_cancel) {}
    use AuthorizesRequests;
    
    public function index(Request $request)
    {
        $booking_list = Booking::query()->where('patient_id', $request->user()->id)->with(["doctor.user", "doctor.specialist", "slot"])->latest("date")->paginate(10);



        return response()->json(['message' => 'booking indexed successfully', "data" => BookingListRescource::collection($booking_list)], 200);
    }

    public function show(Request $request, Booking $booking)
    {

        $this->authorize('view', $booking);
        $booking->load(['doctor.user', 'doctor.specialist', 'slot', 'doctor.availabilities' => function ($query) use ($booking) {
            $query->whereDate(['date' => $booking->date])->orderBy("start_time");
        }]);


        return response()->json([
            'message' => 'Booking retrieved successfully',
            'data' => new BookingDetailsResource($booking),
        ], 200);
    }

    public function feedback(RateBookingRequest $request, Booking $booking)
    {
        $this->authorize('feedback', $booking);
        $feedback = $this->feedbackService->createFeedback($booking, $request->validated());



        return response()->json(['message' => 'feedback created successfully', 'data' => new BookingRateResource($feedback)], 201);
    }

    public function cancel(CancelBookingRequest $request, Booking $booking)
    {
        $this->authorize('cancel', $booking);
        $booking = $this->booking_cancel->cancel($booking, $request->validated()["cancel_reason"]);
        $booking->load(["doctor.specialist", "patient", "doctor.user"]);

        return response()->json(['message' => 'booking canceled successfully', 'data' => new BookingDetailsResource($booking)]);
    }
    public function support(Request $request,Booking $booking){
        
    }
}
