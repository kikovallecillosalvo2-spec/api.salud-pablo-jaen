<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Protege las rutas privadas sin usar sesiones.
 * El token se acepta en:
 *   - Cabecera  Authorization: Bearer <token>
 *   - Cabecera  X-API-Token: <token>
 *   - Parámetro ?token=<token>
 * Si falta o no es válido responde 401 con la estructura JSON unificada.
 */
class AutenticarToken
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $plano = $request->bearerToken()
                ?: $request->header('X-API-Token')
                ?: $request->query('token');

            if (! is_string($plano) || $plano === '') {
                return ApiResponse::respuesta(false, 'No autenticado: falta el token de acceso.', null, 401);
            }

            $token = ApiToken::buscarValido($plano);

            if (! $token || ! $token->user) {
                return ApiResponse::respuesta(false, 'No autenticado: el token no es válido o ha caducado.', null, 401);
            }

            // Se actualiza como mucho una vez por minuto para no escribir en cada petición
            if (! $token->last_used_at || $token->last_used_at->lt(now()->subMinute())) {
                $token->forceFill(['last_used_at' => now()])->saveQuietly();
            }

            $request->attributes->set('api_token', $token);
            $request->setUserResolver(fn () => $token->user);
        } catch (Throwable $e) {
            report($e);

            return ApiResponse::respuesta(false, 'Error al validar el token.', null, 500);
        }

        return $next($request);
    }
}
