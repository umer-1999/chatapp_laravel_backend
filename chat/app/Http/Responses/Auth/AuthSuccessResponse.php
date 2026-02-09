<?php

namespace App\Http\Responses\Auth;

use Illuminate\Http\JsonResponse;

class AuthSuccessResponse
{
    public static function send($data = [], string $message = 'Success', int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }
}
