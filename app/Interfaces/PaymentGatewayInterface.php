<?php

namespace App\Interfaces;

use App\Models\Booking;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    public function sendPayment(Booking $booking): array;

    public function callBack(Request $request);

    public function handleWebhook(Request $request): bool;

    public function refundPayment(Booking $booking): bool;
}
