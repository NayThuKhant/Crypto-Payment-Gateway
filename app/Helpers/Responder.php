<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Response;

class Responder
{
    public static function respond($message, $statusCode, $data = null, $errors = null): JsonResponse
    {
        $response = [
            'message' => $message,
        ];

        if (! is_null($data)) {
            $response['data'] = $data;
        }

        if (! is_null($errors)) {
            $response['errors'] = $errors;
        }

        return Response::json($response, $statusCode);
    }

    public static function ok(string $message = 'OK', $data = []): JsonResponse
    {
        return self::respond($message, 200, $data);
    }

    public static function unauthenticated(string $message = 'Unauthenticated'): JsonResponse
    {
        return self::respond($message, 401);
    }

    public static function unauthorized(string $message = 'Unauthorized'): JsonResponse
    {
        return self::respond($message, 403);
    }

    public static function notFound(string $message = 'Not Found'): JsonResponse
    {
        return self::respond($message, 404);
    }

    public static function invalidated(string $message = 'Validation Failed', $errors = []): JsonResponse
    {
        return self::respond($message, 422, [], $errors);
    }

    public static function internalServerError(string $message = 'Internal Server Error'): JsonResponse
    {
        return self::respond($message, 500);
    }
}
