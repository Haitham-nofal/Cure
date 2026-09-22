<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use App\Services\BookingService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class BookingController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected BookingService $bookingService
    ) {}

    /**
     * Store a newly created booking in storage.
     */
    // public function store(StoreBookingRequest $request): JsonResponse
    // {
    //     $booking = $this->bookingService->createBooking(
    //         patient: $request->user(),
    //         doctorId: (string) $request->validated('doctor_id'),
    //         slotId: (string) $request->validated('slot_id'),
    //         consultationType: (string) $request->validated('consultation_type')
    //     );

    //     return $this->successResponse(
    //         new BookingResource($booking->load(['doctor.user', 'doctor.specialist', 'slot'])),
    //         'Appointment booked successfully.',
    //         201
    //     );
    // }
}
