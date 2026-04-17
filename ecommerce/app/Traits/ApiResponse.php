<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Success Response
     */
    protected function success($data = null, string $message = null, int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => $message ?? __('messages.success'),
            'data' => $data,
        ], $code);
    }

    /**
     * Error Response
     */
    protected function error(string $message = null, int $code = 400, $errors = []): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => $message ?? __('messages.error'),
            'errors' => $errors,
        ], $code);
    }
}
