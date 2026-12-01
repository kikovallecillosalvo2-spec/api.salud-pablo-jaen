<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\HistorialResource;
use App\Http\Resources\UsuarioResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

/** Endpoints del propio paciente (requieren token). */
class PacienteController extends ApiController
{
    /** GET /api/paciente/datos — ficha médica e historial del usuario autenticado */
    public function datos(Request $request): JsonResponse
    {
        try {
            $user = $request->user()->load('historial.medico');

            return $this->ok('Datos médicos del paciente.', [
                'paciente' => new UsuarioResource($user),
                'historial' => HistorialResource::collection($user->historial),
            ]);
        } catch (Throwable $e) {
            return $this->fallo($e, 'No se han podido obtener los datos médicos.');
        }
    }

    /** GET /api/paciente/historial — solo el historial, con filtros opcionales ?desde=&hasta= */
    public function historial(Request $request): JsonResponse
    {
        try {
            $filtros = $this->validar($request, [
                'desde' => ['nullable', 'date'],
                'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
            ]);

            $historial = $request->user()->historial()->with('medico')
                ->when($filtros['desde'] ?? null, fn ($q, $d) => $q->whereDate('fecha', '>=', $d))
                ->when($filtros['hasta'] ?? null, fn ($q, $h) => $q->whereDate('fecha', '<=', $h))
                ->get();

            return $this->ok("Historial médico ({$historial->count()} entradas).", HistorialResource::collection($historial));
        } catch (Throwable $e) {
            return $this->fallo($e, 'No se ha podido obtener el historial.');
        }
    }

    /** PATCH /api/paciente/biometria — actualiza su peso y/o altura */
    public function actualizarBiometria(Request $request): JsonResponse
    {
        try {
            $datos = $this->validar($request, [
                'peso' => ['required_without:altura', 'nullable', 'numeric', 'between:0.5,500'],
                'altura' => ['required_without:peso', 'nullable', 'numeric', 'between:30,260'],
            ], [
                'peso.required_without' => 'Debe enviar el peso, la altura o ambos.',
                'altura.required_without' => 'Debe enviar el peso, la altura o ambos.',
            ]);

            $user = $request->user();
            $user->update(array_filter($datos, fn ($v) => $v !== null));

            return $this->ok('Datos biométricos actualizados.', new UsuarioResource($user->fresh()));
        } catch (Throwable $e) {
            return $this->fallo($e, 'No se han podido actualizar los datos biométricos.');
        }
    }
}
