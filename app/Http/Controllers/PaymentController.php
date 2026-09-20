<?php

namespace App\Http\Controllers;

use App\Interfaces\PaymentGatewayInterface;
use App\Models\Booking;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PaymentController extends Controller
{
    use ApiResponseTrait;

    protected PaymentGatewayInterface $paymentGateway;

    public function __construct(PaymentGatewayInterface $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    public function paymentProcess(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'string', 'uuid', 'exists:bookings,id'],
        ]);

        $booking = Booking::findOrFail($validated['booking_id']);

        Gate::authorize('pay', $booking);

        $response = $this->paymentGateway->sendPayment($booking);

        if (! ($response['success'] ?? false)) {
            return $this->errorResponse('Failed to initiate payment.', 500);
        }

        return $this->successResponse($response, 'Payment initiated successfully.');
    }

    public function callBack(Request $request): JsonResponse
    {
        $isSuccess = $this->paymentGateway->callBack($request);

        if ($isSuccess) {
            return $this->successResponse(
                null,
                'Payment completed successfully and booking confirmed.',
                200
            );
        }

        return $this->errorResponse(
            'Payment verification failed or was not completed.',
            400
        );
    }

    public function handleWebhook(Request $request): JsonResponse
    {
        $handled = $this->paymentGateway->handleWebhook($request);

        if ($handled) {
            return response()->json(['status' => 'success'], 200);
        }

        return response()->json(['error' => 'Webhook handling failed or invalid signature'], 400);
    }
}
