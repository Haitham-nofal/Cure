<?php

namespace App\Http\Controllers\Api\Notification;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\GetUserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct(public GetUserService $getUserService)
    {
         
    }
    /**
     * Get all notifications for a user.
     */
    public function index(): JsonResponse
    {
        $user=auth('api')->user();
      $data= $this->getUserService->authUser($user);  
      
        if (!$user) {
            return response()->json([
                'message' => 'User not found.',
            ], 404);
        }

        $notifications = $user->notifications()
            ->latest()
            ->paginate(15);

        return response()->json([
            'message' => 'Notifications retrieved successfully.',
            'data' => $notifications,
        ]);
    }
}