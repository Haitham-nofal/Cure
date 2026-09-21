<?php

use App\Http\Controllers\Api\BookingControllers\BookAgainController;
use App\Http\Controllers\Api\BookingControllers\BookingCancelationController;
use App\Http\Controllers\Api\BookingControllers\BookingController;
use App\Http\Controllers\Api\BookingControllers\BookingFeedBackController;
use App\Http\Controllers\Api\BookingControllers\BookingSupportController;
use App\Http\Controllers\Api\BookingControllers\BookinRescheduleController;
use App\Http\Controllers\FavouritesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:api')->group(function () {
    Route::apiResource('booking', BookingController::class)->only(['index', 'show']);

    Route::prefix('booking')->group(function () {
        Route::post('/{booking}/feedback', [BookingFeedBackController::class, "feedback"]);
        Route::post('/{booking}/cancel', [BookingCancelationController::class, "cancel"]);
        Route::post('/{booking}/again', [BookAgainController::class, "bookAgain"]);
        Route::post('/{booking}/support', [BookingSupportController::class, "support"]);
        Route::put('/{booking}/reschedule', [BookinRescheduleController::class, "reschedule"]);
    });
});


Route::apiResource('favourites', FavouritesController::class)->middleware('auth:api')->only(['store', 'index', 'destroy']);
