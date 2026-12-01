<?php

use App\Http\Middleware\AutenticarToken;
use App\Http\Middleware\ComprobarRol;
use App\Http\Middleware\ForzarJson;
use App\Support\ApiResponse;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [ForzarJson::class]);
        $middleware->alias([
            'token' => AutenticarToken::class,
            'rol' => ComprobarRol::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Cualquier error en /api/* (ruta inexistente, método no permitido, JSON mal formado,
        // límite de peticiones, error interno...) también sale con { success, message, data }.
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            return match (true) {
                $e instanceof ValidationException => ApiResponse::respuesta(false, 'Los datos enviados no son válidos.', $e->errors(), 422),
                $e instanceof NotFoundHttpException => ApiResponse::respuesta(false, 'Recurso no encontrado.', null, 404),
                $e instanceof MethodNotAllowedHttpException => ApiResponse::respuesta(false, 'Método HTTP no permitido para esta ruta.', null, 405),
                $e instanceof ThrottleRequestsException => ApiResponse::respuesta(false, 'Demasiadas peticiones. Inténtelo más tarde.', null, 429),
                $e instanceof HttpExceptionInterface => ApiResponse::respuesta(false, $e->getMessage() ?: 'Error en la petición.', null, $e->getStatusCode()),
                default => ApiResponse::respuesta(false, 'Error interno del servidor.', config('app.debug') ? ['excepcion' => $e->getMessage()] : null, 500),
            };
        });
    })->create();
