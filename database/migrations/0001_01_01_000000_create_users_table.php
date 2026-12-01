<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Usuarios del servicio de salud: datos básicos, rol (paciente | medico) y datos biométricos.
 * La API no usa sesiones: no se crean las tablas sessions ni password_reset_tokens.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // Datos básicos
            $table->string('name', 100);
            $table->string('apellidos', 150);
            $table->string('dni', 9)->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->date('fecha_nacimiento')->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('numero_tarjeta_sanitaria', 20)->nullable()->unique();
            // Rol
            $table->enum('rol', ['paciente', 'medico'])->default('paciente')->index();
            // Solo médicos
            $table->string('numero_colegiado', 20)->nullable()->unique();
            $table->string('especialidad', 100)->nullable();
            // Datos biométricos (pacientes)
            $table->decimal('peso', 5, 2)->nullable()->comment('kg');
            $table->decimal('altura', 5, 2)->nullable()->comment('cm');
            $table->json('alergias')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
