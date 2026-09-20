<?php

namespace App\Http\Controllers\Api;
use App\Http\Requests\StorePaymentMethodRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCardRequest;
use App\Http\Resources\PaymentMethodResource;
use App\Http\Traits\ApiResponse;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentMethodController extends Controller
{
    use ApiResponse;
    //
    public function index(Request $request)
    {
      
       $patientId = auth()->id() ?? $request->input('patient_id', '01a0a146-efee-7241-a72a-860cee56546c');

        $paymentMethods = PaymentMethod::where('patient_id',$patientId)->get();
        return $this->successResponse(PaymentMethodResource::collection($paymentMethods), 'Payment methods retrieved successfully');
    }

    public function store(StoreCardRequest $request)
{
    $patientId = auth()->id() ?? $request->input('patient_id', '01a0a146-efee-7241-a72a-860cee56546c');
        $paymentMethod = DB::transaction(function () use ($request, $patientId) {
    $isFirst = PaymentMethod::where('patient_id', $patientId)->count() === 0;

    if ($request->boolean('is_default')) {
        PaymentMethod::where('patient_id', $patientId)->update(['is_default' => false]);
    }

  return  $paymentMethod = PaymentMethod::create([
        'patient_id' => $patientId,
        'card_token' => $request->card_token,
        'brand' => $request->brand,
        'last4' => $request->last4,
        'is_default' => $isFirst ? true : $request->boolean('is_default', false),
    ]);
        });

    return $this->successResponse(
        new PaymentMethodResource($paymentMethod),
        'Payment method added successfully',
        201
    );
}
}
