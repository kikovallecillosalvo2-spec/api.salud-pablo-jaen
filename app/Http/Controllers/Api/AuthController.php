<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\UsuarioResource;
use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Throwable;

class AuthController extends ApiController
{
    /** POST /api/register (público) */
    public function register(Request $request): JsonResponse
    {
        try {
            $datos = $this->validar($request, [
                'name' => ['required', 'string', 'max:100'],
                'apellidos' => ['required', 'string', 'max:150'],
                'dni' => ['required', 'string', 'regex:/^[0-9XYZ][0-9]{7}[A-Z]$/i', 'unique:users,dni'],
                'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
                'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
                'telefono' => ['nullable', 'string', 'max:20'],
                'rol' => ['sometimes', Rule::in([User::ROL_PACIENTE, User::ROL_MEDICO])],
                // Paciente
                'numero_tarjeta_sanitaria' => ['nullable', 'string', 'max:20', 'unique:users,numero_tarjeta_sanitaria'],
                'peso' => ['nullable', 'numeric', 'between:0.5,500'],
                'altura' => ['nullable', 'numeric', 'between:30,260'],
                'alergias' => ['nullable', 'array'],
                'alergias.*' => ['string', 'max:100'],
                // Médico
                'numero_colegiado' => ['required_if:rol,medico', 'nullable', 'string', 'max:20', 'unique:users,numero_colegiado'],
                'especialidad' => ['required_if:rol,medico', 'nullable', 'string', 'max:100'],
            ], ['dni.regex' => 'El DNI/NIE no tiene un formato válido (ej. 12345678Z).']);

            $datos['rol'] ??= User::ROL_PACIENTE;
            $datos['dni'] = strtoupper($datos['dni']);
            if ($datos['rol'] === User::ROL_MEDICO) {
                // Un médico no tiene datos biométricos en este sistema
                unset($datos['peso'], $datos['altura'], $datos['alergias'], $datos['numero_tarjeta_sanitaria']);
            } else {
                unset($datos['numero_colegiado'], $datos['especialidad']);
            }

            $user = User::create($datos);

            return $this->ok('Usuario registrado correctamente. Ya puede iniciar sesión.', new UsuarioResource($user), 201);
        } catch (Throwable $e) {
            return $this->fallo($e, 'No se ha podido registrar el usuario.');
        }
    }

    /** POST /api/login (público): devuelve un token único */
    public function login(Request $request): JsonResponse
    {
        try {
            $datos = $this->validar($request, [
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ]);

            $user = User::where('email', $datos['email'])->first();

            if (! $user || ! Hash::check($datos['password'], $user->password)) {
                return $this->error('Credenciales incorrectas.', 401);
            }

            [$token, $plano] = DB::transaction(function () use ($user) {
                // Limpieza de tokens caducados del usuario
                $user->tokens()->whereNotNull('expires_at')->where('expires_at', '<=', now())->delete();

                return ApiToken::emitir($user);
            });

            return $this->ok('Login correcto.', [
                'token' => $plano,
                'tipo' => 'Bearer',
                'expira_en' => $token->expires_at?->toIso8601String(),
                'usuario' => new UsuarioResource($user),
            ]);
        } catch (Throwable $e) {
            return $this->fallo($e, 'No se ha podido iniciar sesión.');
        }
    }

    /** POST /api/logout (token): revoca el token usado en la petición */
    public function logout(Request $request): JsonResponse
    {
        try {
            $request->attributes->get('api_token')?->delete();

            return $this->ok('Sesión cerrada: el token ha sido revocado.');
        } catch (Throwable $e) {
            return $this->fallo($e, 'No se ha podido cerrar la sesión.');
        }
    }

    /** GET /api/me (token): datos del usuario autenticado */
    public function me(Request $request): JsonResponse
    {
        try {
            return $this->ok('Usuario autenticado.', new UsuarioResource($request->user()));
        } catch (Throwable $e) {
            return $this->fallo($e, 'No se han podido obtener los datos del usuario.');
        }
    }
}
