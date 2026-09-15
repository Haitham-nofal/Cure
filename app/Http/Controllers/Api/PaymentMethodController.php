<?php

namespace App\Http\Controllers\Api;
use App\Http\Requests\StorePaymentMethodRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCardRequest;
use App\Http\Resources\PaymentMethodResource;
use App\Http\Traits\ApiResponse;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    use ApiResponse;
    //
    public function index(Request $request)
    {
        $paymentMethods=PaymentMethod::all();
        // $paymentMethods = PaymentMethod::where('patient_id', $request->user()->id)->get();
        return $this->successResponse(PaymentMethodResource::collection($paymentMethods), 'Payment methods retrieved successfully');
    }

    public function store(StoreCardRequest $request)
{
    $patientId = $request->patient_id;

    $isFirst = PaymentMethod::where('patient_id', $patientId)->count() === 0;

    if ($request->boolean('is_default')) {
        PaymentMethod::where('patient_id', $patientId)->update(['is_default' => false]);
    }

    $paymentMethod = PaymentMethod::create([
        'patient_id' => $patientId,
        'card_token' => $request->card_token,
        'brand' => $request->brand,
        'last4' => $request->last4,
        'is_default' => $isFirst ? true : $request->boolean('is_default', false),
    ]);

    return $this->successResponse(
        new PaymentMethodResource($paymentMethod),
        'Payment method added successfully',
        201
    );
}
}
