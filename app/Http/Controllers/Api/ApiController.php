<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

abstract class ApiController extends Controller
{
    use ApiResponse;

    /** Valida y devuelve solo los campos validados (lanza ValidationException si falla). */
    protected function validar(Request $request, array $reglas, array $mensajes = []): array
    {
        return validator($request->all(), $reglas, $mensajes)->validate();
    }

    /** Respuesta común para los catch de los controladores. */
    protected function fallo(Throwable $e, string $mensaje): JsonResponse
    {
        if ($e instanceof ValidationException) {
            return $this->error('Los datos enviados no son válidos.', 422, $e->errors());
        }

        report($e);

        return $this->error($mensaje, 500, config('app.debug') ? ['excepcion' => $e->getMessage()] : null);
    }
}
