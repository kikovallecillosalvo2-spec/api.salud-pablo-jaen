<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    public const ROL_PACIENTE = 'paciente';
    public const ROL_MEDICO = 'medico';

    protected $fillable = [
        'name', 'apellidos', 'dni', 'email', 'password', 'fecha_nacimiento', 'telefono',
        'numero_tarjeta_sanitaria', 'rol', 'numero_colegiado', 'especialidad',
        'peso', 'altura', 'alergias',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'fecha_nacimiento' => 'date:Y-m-d',
            'peso' => 'float',
            'altura' => 'float',
            'alergias' => 'array',
        ];
    }

    public function tokens(): HasMany
    {
        return $this->hasMany(ApiToken::class);
    }

    /** Entradas del historial de este usuario como paciente. */
    public function historial(): HasMany
    {
        return $this->hasMany(HistorialMedico::class, 'paciente_id')->orderByDesc('fecha')->orderByDesc('id');
    }

    /** Entradas que este usuario ha registrado como médico. */
    public function entradasRegistradas(): HasMany
    {
        return $this->hasMany(HistorialMedico::class, 'medico_id');
    }

    public function esMedico(): bool
    {
        return $this->rol === self::ROL_MEDICO;
    }

    public function scopePacientes(Builder $query): Builder
    {
        return $query->where('rol', self::ROL_PACIENTE);
    }

    /** Índice de masa corporal calculado a partir de peso (kg) y altura (cm). */
    public function imc(): ?float
    {
        if (! $this->peso || ! $this->altura) {
            return null;
        }

        return round($this->peso / (($this->altura / 100) ** 2), 1);
    }
}
