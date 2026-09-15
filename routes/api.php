<?php

use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\PrivacyPolicyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('payment-methods', [PaymentMethodController::class, 'index']);
Route::post('store-payment-methods', [PaymentMethodController::class, 'store']);
Route::get('faqs', [FaqController::class, 'index']);
Route::get('privacy-policy', [PrivacyPolicyController::class, 'index']);
