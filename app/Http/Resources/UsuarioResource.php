<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UsuarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $base = [
            'id' => $this->id,
            'nombre' => $this->name,
            'apellidos' => $this->apellidos,
            'dni' => $this->dni,
            'email' => $this->email,
            'fecha_nacimiento' => $this->fecha_nacimiento?->format('Y-m-d'),
            'telefono' => $this->telefono,
            'rol' => $this->rol,
        ];

        if ($this->esMedico()) {
            return $base + [
                'numero_colegiado' => $this->numero_colegiado,
                'especialidad' => $this->especialidad,
            ];
        }

        return $base + [
            'numero_tarjeta_sanitaria' => $this->numero_tarjeta_sanitaria,
            'datos_biometricos' => [
                'peso_kg' => $this->peso,
                'altura_cm' => $this->altura,
                'imc' => $this->imc(),
                'alergias' => $this->alergias ?? [],
            ],
        ];
    }
}
