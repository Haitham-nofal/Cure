<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\Notification\NotificationController;
use App\Http\Controllers\Api\Notification\NotificationStatusController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\PrivacyPolicyController;
use App\Http\Controllers\Api\SearchApiController;
use App\Http\Controllers\AuthController;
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
Route::middleware('auth:api')->group(function () {
    Route::post('/bookings', [BookingController::class, 'store'])->name('api.bookings.store');
    Route::post('/doctor/{doctor}/book', [BookingController::class, 'store'])->name('api.doctor.book');
    Route::post('/payments', [PaymentController::class, 'paymentProcess'])->name('api.payments.store');
    Route::post('/payment/process', [PaymentController::class, 'paymentProcess']);
});

Route::match(['GET', 'POST'], '/payment/callback', [PaymentController::class, 'callBack']);
Route::post('/stripe/webhook', [PaymentController::class, 'handleWebhook']);
Route::prefix('/auth')->name('auth.')->group(function () {

    Route::middleware(['throttle:auth-otp'])->group(function () {

        Route::post('/register', [AuthController::class, 'register'])->name('register');

        Route::post('/login', [AuthController::class, 'login'])->name('login');

        Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');

        Route::post('/delete-otp', [AuthController::class, 'requestDeletion'])->middleware('auth:api')->name('delete-otp');
    });

    Route::post('/resend', [AuthController::class, 'resend'])->middleware('throttle:auth-resend')->name('resend');

    Route::middleware(['throttle:auth-verify'])->group(function () {

        Route::post('/register/verify', [AuthController::class, 'verifyRegister'])->name('register-verify');

        Route::post('/login/verify', [AuthController::class, 'verifyLogin'])->name('login-verify');

        Route::post('/verify-reset-otp', [AuthController::class, 'verifyResetOtp'])->name('verify-reset-otp');
    });

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:auth-reset-password')->name('reset-password');

    Route::middleware(['throttle:auth-token'])->group(function () {
        Route::post('/refresh', [AuthController::class, 'refresh'])->name('refresh');

        Route::post('/logout', [AuthController::class, 'logout'])->middleware(['auth:api'])->name('logout');
    });
});

Route::delete('/user', [AccountController::class, 'destroy'])->middleware('auth:api')->name('account.delete');

// Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1,login');
// })->middleware('auth:api');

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
// >>>>>>> 2c57f0c5e462aa7a552a3d4d94c4dc3f713096b6

Route::get('/search', SearchApiController::class);
Route::middleware('auth:api')->prefix('user')->group(function () {

    // Get all notifications
    Route::get('/notifications', [NotificationController::class, 'index']);

    // Get unread notifications
    Route::get('/unread-messages', [NotificationStatusController::class, 'unread']);

    // Mark one notification as read
    Route::patch('/read/{notificationId}/notification', [NotificationStatusController::class, 'markAsRead']);

    // Mark all notifications as read
    Route::patch('/read-all', [NotificationStatusController::class, 'markAllAsRead']);
})->middleware('auth:api');
