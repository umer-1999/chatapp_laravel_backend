<?php

namespace App\Http\Responses\Channel;

use Illuminate\Http\JsonResponse;

class ChannelSuccessResponse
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
