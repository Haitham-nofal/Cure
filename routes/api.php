<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\PrivacyPolicyController;
use App\Http\Controllers\Api\HomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('/auth')->name('auth.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1,register')->name('register');

    Route::post('/verify', [AuthController::class, 'verify'])->middleware('throttle:5,1,verify')->name('verify');

    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1,login')->name('login');

    Route::post('/resend', [AuthController::class, 'resend'])->middleware('throttle:5,1,resend')->name('resend');

    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:5,1,forgot-password')->name('forgot-password');

    Route::post('/verify-reset-otp', [AuthController::class, 'verifyResetOtp'])->middleware('throttle:5,1,verify-reset-otp')->name('verify-reset-otp');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1,reset-password')->name('reset-password');

    Route::post('/refresh', [AuthController::class, 'refresh'])->middleware('throttle:10,1,refresh')->name('refresh');

    Route::post('/logout', [AuthController::class, 'logout'])->middleware(['auth:api', 'throttle:10,1,logout'])->name('logout');

    Route::post('/delete-otp', [AuthController::class, 'requestDeletion'])->middleware('auth:api')->name('delete-otp');
});

Route::delete('/user', [AccountController::class, 'destroy'])->middleware('auth:api')->name('account.delete');

// Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1,login');
})->middleware('auth:api');


Route::get('payment-methods', [PaymentMethodController::class, 'index']);
Route::post('store-payment-methods', [PaymentMethodController::class, 'store']);
Route::get('faqs', [FaqController::class, 'index']);
Route::get('privacy-policy', [PrivacyPolicyController::class, 'index']);

Route::prefix('home')->group(function () {
    Route::get('specialties', [HomeController::class, 'specialties']);
    Route::get('doctors-nearby', [HomeController::class, 'nearbyDoctors']);
    Route::get('doctors-top-rated', [HomeController::class, 'topRatedDoctors']);
    Route::get('reviews', [HomeController::class, 'reviews']);
});
