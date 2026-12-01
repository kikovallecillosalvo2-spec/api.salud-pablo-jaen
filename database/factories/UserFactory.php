<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $numero = fake()->unique()->numberBetween(10000000, 99999999);

        return [
            'name' => fake()->firstName(),
            'apellidos' => fake()->lastName().' '.fake()->lastName(),
            'dni' => $numero.'TRWAGMYFPDXBNJZSQVHLCKE'[$numero % 23],
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('Paciente123'),
            'fecha_nacimiento' => fake()->dateTimeBetween('-90 years', '-1 year')->format('Y-m-d'),
            'telefono' => fake()->numerify('6########'),
            'numero_tarjeta_sanitaria' => 'AN'.fake()->unique()->numerify('##########'),
            'rol' => User::ROL_PACIENTE,
            'peso' => fake()->randomFloat(1, 45, 110),
            'altura' => fake()->numberBetween(150, 195),
            'alergias' => [],
        ];
    }

    public function medico(): static
    {
        return $this->state(fn () => [
            'rol' => User::ROL_MEDICO,
            'numero_colegiado' => fake()->unique()->numerify('11#######'),
            'especialidad' => 'Medicina Familiar y Comunitaria',
            'numero_tarjeta_sanitaria' => null, 'peso' => null, 'altura' => null, 'alergias' => null,
        ]);
    }
}
