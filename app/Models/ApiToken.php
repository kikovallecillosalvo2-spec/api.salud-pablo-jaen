<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ApiToken extends Model
{
    protected $fillable = ['user_id', 'nombre', 'token', 'last_used_at', 'expires_at'];

    protected $hidden = ['token'];

    protected function casts(): array
    {
        return ['last_used_at' => 'datetime', 'expires_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Crea un token para el usuario y devuelve [modelo, token en claro].
     * El token en claro solo se muestra una vez; en la BD se guarda su hash.
     */
    public static function emitir(User $user, string $nombre = 'login'): array
    {
        $plano = Str::random(64);
        $horas = (int) config('api.token_horas', 24);

        $modelo = $user->tokens()->create([
            'nombre' => $nombre,
            'token' => hash('sha256', $plano),
            'expires_at' => $horas > 0 ? now()->addHours($horas) : null,
        ]);

        return [$modelo, $plano];
    }

    /** Busca un token válido (existente y no caducado) a partir del valor en claro. */
    public static function buscarValido(string $plano): ?self
    {
        return static::with('user')
            ->where('token', hash('sha256', $plano))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->first();
    }
}
