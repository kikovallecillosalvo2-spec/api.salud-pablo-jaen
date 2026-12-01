<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restringe una ruta a uno o varios roles. Uso: ->middleware('rol:medico')
 * Debe ir después de 'token'. Si el rol no coincide responde 403.
 */
class ComprobarRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return ApiResponse::respuesta(false, 'No autenticado.', null, 401);
        }

        if (! in_array($user->rol, $roles, true)) {
            return ApiResponse::respuesta(false, 'Acceso denegado: esta acción requiere rol '.implode(' o ', $roles).'.', null, 403);
        }

        return $next($request);
    }
}
