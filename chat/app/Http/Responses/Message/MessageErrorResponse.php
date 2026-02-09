<?php

namespace App\Http\Responses\Message;

use Illuminate\Http\JsonResponse;

class MessageErrorResponse
{
    public static function send(string $message = 'Error', $errors = null, int $statusCode = 400): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }
}
