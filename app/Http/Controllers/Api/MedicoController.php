<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\HistorialResource;
use App\Http\Resources\UsuarioResource;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

/** Gestión médica (requieren token + rol médico). */
class MedicoController extends ApiController
{
    /** GET /api/medico/pacientes — listado de pacientes (búsqueda opcional ?buscar=) */
    public function pacientes(Request $request): JsonResponse
    {
        try {
            $buscar = trim((string) $request->query('buscar', ''));

            $pacientes = User::pacientes()
                ->when($buscar !== '', fn ($q) => $q->where(fn ($w) => $w
                    ->where('name', 'like', "%{$buscar}%")
                    ->orWhere('apellidos', 'like', "%{$buscar}%")
                    ->orWhere('dni', 'like', "%{$buscar}%")))
                ->withCount('historial')
                ->orderBy('apellidos')->get();

            return $this->ok("Pacientes encontrados: {$pacientes->count()}.", $pacientes->map(fn (User $p) => [
                'id' => $p->id,
                'nombre' => trim($p->name.' '.$p->apellidos),
                'dni' => $p->dni,
                'numero_tarjeta_sanitaria' => $p->numero_tarjeta_sanitaria,
                'entradas_historial' => $p->historial_count,
            ]));
        } catch (Throwable $e) {
            return $this->fallo($e, 'No se ha podido obtener el listado de pacientes.');
        }
    }

    /** GET /api/medico/pacientes/{id} — ficha e historial completo */
    public function ficha(int $id): JsonResponse
    {
        try {
            $paciente = $this->paciente($id)->load('historial.medico');

            return $this->ok('Ficha completa del paciente.', [
                'paciente' => new UsuarioResource($paciente),
                'historial' => HistorialResource::collection($paciente->historial),
            ]);
        } catch (ModelNotFoundException) {
            return $this->error('Paciente no encontrado.', 404);
        } catch (Throwable $e) {
            return $this->fallo($e, 'No se ha podido obtener la ficha del paciente.');
        }
    }

    /** POST /api/medico/pacientes/{id}/historial — añade una entrada firmada por el médico autenticado */
    public function nuevaEntrada(Request $request, int $id): JsonResponse
    {
        try {
            $paciente = $this->paciente($id);

            $datos = $this->validar($request, [
                'fecha' => ['nullable', 'date', 'before_or_equal:today'],
                'motivo_consulta' => ['required', 'string', 'max:255'],
                'diagnostico' => ['required', 'string', 'max:5000'],
                'tratamiento' => ['nullable', 'string', 'max:5000'],
                'observaciones' => ['nullable', 'string', 'max:5000'],
            ]);

            $entrada = $paciente->historial()->create($datos + [
                'fecha' => $datos['fecha'] ?? now()->toDateString(),
                'medico_id' => $request->user()->id,
            ]);

            return $this->ok('Entrada añadida al historial del paciente.', new HistorialResource($entrada->load('medico')), 201);
        } catch (ModelNotFoundException) {
            return $this->error('Paciente no encontrado.', 404);
        } catch (Throwable $e) {
            return $this->fallo($e, 'No se ha podido añadir la entrada al historial.');
        }
    }

    /** PUT /api/medico/pacientes/{id}/alergias — sustituye la lista de alergias */
    public function actualizarAlergias(Request $request, int $id): JsonResponse
    {
        try {
            $paciente = $this->paciente($id);

            $datos = $this->validar($request, [
                'alergias' => ['present', 'array'],
                'alergias.*' => ['required', 'string', 'distinct:ignore_case', 'max:100'],
            ], ['alergias.present' => 'Debe enviar el campo alergias (puede ser una lista vacía).']);

            $paciente->update(['alergias' => array_values(array_map('trim', $datos['alergias']))]);

            return $this->ok('Alergias del paciente actualizadas.', new UsuarioResource($paciente->fresh()));
        } catch (ModelNotFoundException) {
            return $this->error('Paciente no encontrado.', 404);
        } catch (Throwable $e) {
            return $this->fallo($e, 'No se han podido actualizar las alergias.');
        }
    }

    private function paciente(int $id): User
    {
        return User::pacientes()->findOrFail($id);
    }
}
