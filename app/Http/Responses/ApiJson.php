<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\JsonResponse;

class ApiJson
{
    public static function success(mixed $data, ?string $message = null, int $status = 200): JsonResponse
    {
        $payload = [
            'success' => true,
            'data' => $data,
        ];

        if ($message !== null) {
            $payload['message'] = $message;
        }

        return response()->json($payload, $status);
    }

    public static function created(mixed $data, ?string $message = 'Issue created.'): JsonResponse
    {
        return self::success($data, $message, 201);
    }

    public static function validationFailed(Validator $validator, ?string $message = 'Validation failed.'): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $validator->errors(),
            'data' => null,
        ], 422);
    }

    public static function notFound(?string $message = 'Resource not found.'): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
        ], 404);
    }
}
