<?php

use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\FavouritesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:api')->prefix('booking')->group(function(){
    Route::get("/",[BookingController::class,'index']);
    Route::get("/{booking}",[BookingController::class,'show']);
    Route::post('/{booking}/feedback',[BookingController::class,"feedback"]);
    Route::post('/{booking}/cancel',[BookingController::class,"cancel"]);
    Route::post('/{booking}/again',[BookingController::class,"bookAgain"]);
    Route::post('/{booking}/support',[BookingController::class,"support"]);
    Route::put('/{booking}/reschedule',[BookingController::class,"reschedule"]);
});

Route::middleware('auth:api')->prefix('favourites')->group(function(){
    Route::post('/',[FavouritesController::class,'add']);
    Route::get('/',[FavouritesController::class,'index']);
    Route::delete('/{favourit}',[FavouritesController::class,'delete']);

});