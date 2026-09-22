<?php

namespace App\Http\Controllers\Api\BookingControllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use App\Http\Resources\BookingResources\BookingDetailsResource;
use App\Http\Resources\BookingResources\BookingListResource;
use App\Jobs\SendBookingNotificationJob;
use App\Models\Booking;
use App\Services\BookingService;
use App\Traits\ApiResponseTrait;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    
    use AuthorizesRequests,ApiResponseTrait;
    public function __construct(protected BookingService $bookingService)
    {
       
    }
    
    public function index(Request $request)
    {
        $booking_list = Booking::query()->where('patient_id', Auth::id())->with(["doctor.user", "doctor.specialist", "slot"])->latest("date")->paginate(10);



        return response()->json(['message' => 'booking indexed successfully', "data" => BookingListResource::collection($booking_list)], 200);
    }

    public function show(Booking $booking)
    {

        $this->authorize('view', $booking);
        $booking->load(['doctor.user', 'doctor.specialist', 'slot', 'doctor.availabilities' => function ($query) use ($booking) {
            $query->whereDate('date' , $booking->date)->orderBy("start_time");
        }]);


        return response()->json([
            'message' => 'Booking retrieved successfully',
            'data' => new BookingDetailsResource($booking),
        ], 200);
    }

  
        public function store(StoreBookingRequest $request): JsonResponse
    {
       
        $booking = $this->bookingService->createBooking(
            patient: $request->user(),
            doctorId: (string) $request->validated('doctor_id'),
            slotId: (string) $request->validated('slot_id'),
            consultationType: (string) $request->validated('consultation_type')
        );
 
$booking->update([
    'status' => 'confirmed',
]);

SendBookingNotificationJob::dispatch(
    $booking->id,
    'confirmed'
);
        return $this->successResponse(
            new BookingResource($booking->load(['doctor.user', 'doctor.specialist', 'slot'])),
            'Appointment booked successfully.',
            201
        );
    }

  
    // public function support(Request $request,Booking $booking){
    //     $this->authorize('support',$booking);

        
    // }
  

 
}
