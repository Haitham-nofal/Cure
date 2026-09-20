<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Send a success JSON response.
     */
    public function success(
        mixed $data = [],
        ?string $message = 'Success',
        int|string|bool $status = 200
    ): JsonResponse {
        $statusCode = is_int($status) ? $status : 200;

        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    /**
     * Send an error JSON response.
     */
    public function error(
        mixed $data = [],
        ?string $message = 'Error',
        int|string|bool $status = 400
    ): JsonResponse {
        $statusCode = is_int($status) ? $status : 400;

        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }
}
