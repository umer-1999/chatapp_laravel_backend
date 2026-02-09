<?php

namespace App\Http\Responses\Team;

use Illuminate\Http\JsonResponse;

class TeamSuccessResponse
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
