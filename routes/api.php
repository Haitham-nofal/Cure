<?php

use App\Http\Controllers\Api\Notification\NotificationController;
use App\Http\Controllers\Api\Notification\NotificationStatusController;
use App\Http\Controllers\Api\SearchApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

 


Route::get('/search', SearchApiController::class);
Route::prefix('notifications')->group(function () {

    // Get all notifications
    Route::get('/{userId}', [
        NotificationController::class,
        'index',
    ]);

    // Get unread notifications
    Route::get('/{userId}/unread', [
        NotificationStatusController::class,
        'unread',
    ]);

    // Mark one notification as read
    Route::patch('/{userId}/{notificationId}/read', [
        NotificationStatusController::class,
        'markAsRead',
    ]);

    // Mark all notifications as read
    Route::patch('/{userId}/read-all', [
        NotificationStatusController::class,
        'markAllAsRead',
    ]);
});



// php artisan install:api
// composer require laravel/scout