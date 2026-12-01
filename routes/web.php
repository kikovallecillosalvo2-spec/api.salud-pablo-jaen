<?php

use App\Support\ApiResponse;
use Illuminate\Support\Facades\Route;

// Esta aplicación es solo una API: la raíz informa de dónde están los endpoints.
Route::get('/', fn () => ApiResponse::respuesta(true, 'API Salud - servicio público de salud (Laravel). Los endpoints están bajo /api.', [
    'publicos' => ['POST /api/register', 'POST /api/login'],
    'paciente' => ['GET /api/me', 'GET /api/paciente/datos', 'GET /api/paciente/historial', 'PATCH /api/paciente/biometria', 'POST /api/logout'],
    'medico' => ['GET /api/medico/pacientes', 'GET /api/medico/pacientes/{id}', 'POST /api/medico/pacientes/{id}/historial', 'PUT /api/medico/pacientes/{id}/alergias'],
], 200));
