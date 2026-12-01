<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HistorialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'fecha' => $this->fecha?->format('Y-m-d'),
            'motivo_consulta' => $this->motivo_consulta,
            'diagnostico' => $this->diagnostico,
            'tratamiento' => $this->tratamiento,
            'observaciones' => $this->observaciones,
            'medico' => $this->whenLoaded('medico', fn () => $this->medico ? [
                'id' => $this->medico->id,
                'nombre' => trim($this->medico->name.' '.$this->medico->apellidos),
                'especialidad' => $this->medico->especialidad,
                'numero_colegiado' => $this->medico->numero_colegiado,
            ] : null),
            'creado_en' => $this->created_at?->toIso8601String(),
        ];
    }
}
