<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

/**
 * Estructura JSON unificada de todas las respuestas de la API:
 * { "success": bool, "message": string, "data": mixed }
 */
trait ApiResponse
{
    protected function ok(string $message, mixed $data = null, int $status = 200): JsonResponse
    {
        return self::respuesta(true, $message, $data, $status);
    }

    protected function error(string $message, int $status = 400, mixed $data = null): JsonResponse
    {
        return self::respuesta(false, $message, $data, $status);
    }

    public static function respuesta(bool $success, string $message, mixed $data, int $status): JsonResponse
    {
        return response()->json(
            ['success' => $success, 'message' => $message, 'data' => $data],
            $status,
            [],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
    }
}
