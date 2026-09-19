<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\BookAgainRequest;
use App\Http\Requests\Booking\BookRescheduleRequest;
use App\Http\Requests\Booking\CancelBookingRequest;
use App\Http\Requests\Booking\RateBookingRequest;
use App\Http\Resources\BookingAgainResource;
use App\Http\Resources\BookingDetailsResource;
use App\Http\Resources\BookingListRescource;
use App\Http\Resources\BookingRateResource;
use App\Models\Booking;
use App\Services\BookingServicies\BookingAgainService;
use App\Services\BookingServicies\BookingCancelService;
use App\Services\BookingServicies\BookingRescheduleService;
use App\Services\BookingServicies\FeedbackService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;



class BookingController extends Controller
{
    public function __construct(protected FeedbackService $feedbackService, protected BookingCancelService $booking_cancel,protected BookingAgainService $booking_again,protected BookingRescheduleService $booking_reschedule) {}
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
    // public function support(Request $request,Booking $booking){
    //     $this->authorize('support',$booking);

        
    // }
    public function bookAgain(BookAgainRequest $request , Booking $booking){
        $this->authorize('bookingAgain',$booking);
        $data =$request->validated();
        $newBooking=$this->booking_again->BookAgain($booking,$data['uuid']);
        $newBooking->load('patient.user','doctor.specialist','slot','doctor.user');


        return response()->json(['message'=>'booking created again successfully','data'=> new BookingAgainResource($newBooking)]);

    }

    public function reschedule(BookRescheduleRequest $request,Booking $booking){
        $this->authorize('reschedule',$booking);
        $newBooking=$this->booking_reschedule->rescheduleService($booking,$request->validated()['slot_id']);

        return response()->json(['message'=>'booking rescheduled successfully','data'=> new BookingAgainResource($newBooking)]);


    }
}
