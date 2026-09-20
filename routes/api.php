<?php

use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/doctor/{doctor}', [DoctorController::class, 'show'])
    ->name('api.doctor.show')
    ->missing(function () {
        return response()->json(['message' => 'Doctor not found.'], 404);
    });
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/bookings', [BookingController::class, 'store'])->name('api.bookings.store');
    Route::post('/doctor/{doctor}/book', [BookingController::class, 'store'])->name('api.doctor.book');
    Route::post('/payments', [PaymentController::class, 'paymentProcess'])->name('api.payments.store');
    Route::post('/payment/process', [PaymentController::class, 'paymentProcess']);
});

Route::match(['GET', 'POST'], '/payment/callback', [PaymentController::class, 'callBack']);
Route::post('/stripe/webhook', [PaymentController::class, 'handleWebhook']);
