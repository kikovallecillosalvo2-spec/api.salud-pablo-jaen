<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MedicoController;
use App\Http\Controllers\Api\PacienteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API del servicio público de salud (prefijo /api)
|--------------------------------------------------------------------------
| Sin sesiones: el acceso privado se hace con el token devuelto por /login,
| enviado como "Authorization: Bearer <token>", cabecera "X-API-Token" o "?token=".
*/

// Públicas
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:30,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:30,1');

// Privadas: requieren token
Route::middleware('token')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Paciente
    Route::prefix('paciente')->group(function () {
        Route::get('/datos', [PacienteController::class, 'datos']);
        Route::get('/historial', [PacienteController::class, 'historial']);
        Route::patch('/biometria', [PacienteController::class, 'actualizarBiometria']);
    });

    // Médico: requiere además rol médico
    Route::prefix('medico')->middleware('rol:medico')->group(function () {
        Route::get('/pacientes', [MedicoController::class, 'pacientes']);
        Route::get('/pacientes/{id}', [MedicoController::class, 'ficha'])->whereNumber('id');
        Route::post('/pacientes/{id}/historial', [MedicoController::class, 'nuevaEntrada'])->whereNumber('id');
        Route::put('/pacientes/{id}/alergias', [MedicoController::class, 'actualizarAlergias'])->whereNumber('id');
    });
});
