<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Datos de prueba: 2 médicos y 2 pacientes con su historial.
 * Credenciales (ver README):
 *   Médico:    laura.martinez@salud.test / Medico1234
 *   Médico:    carlos.ruiz@salud.test    / Medico1234
 *   Paciente:  juan.perez@salud.test     / Paciente1234
 *   Paciente:  maria.lopez@salud.test    / Paciente1234
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $laura = User::create([
            'name' => 'Laura', 'apellidos' => 'Martínez Gómez', 'dni' => '11111111H',
            'email' => 'laura.martinez@salud.test', 'password' => 'Medico1234',
            'fecha_nacimiento' => '1980-04-12', 'telefono' => '956100100', 'rol' => User::ROL_MEDICO,
            'numero_colegiado' => '111104521', 'especialidad' => 'Medicina Familiar y Comunitaria',
        ]);

        $carlos = User::create([
            'name' => 'Carlos', 'apellidos' => 'Ruiz Sánchez', 'dni' => '22222222J',
            'email' => 'carlos.ruiz@salud.test', 'password' => 'Medico1234',
            'fecha_nacimiento' => '1975-09-30', 'telefono' => '956100200', 'rol' => User::ROL_MEDICO,
            'numero_colegiado' => '111103377', 'especialidad' => 'Cardiología',
        ]);

        $juan = User::create([
            'name' => 'Juan', 'apellidos' => 'Pérez García', 'dni' => '33333333P',
            'email' => 'juan.perez@salud.test', 'password' => 'Paciente1234',
            'fecha_nacimiento' => '1990-06-15', 'telefono' => '600111222', 'rol' => User::ROL_PACIENTE,
            'numero_tarjeta_sanitaria' => 'AN0123456789', 'peso' => 82.5, 'altura' => 178,
            'alergias' => ['Penicilina', 'Polen de gramíneas'],
        ]);

        $maria = User::create([
            'name' => 'María', 'apellidos' => 'López Fernández', 'dni' => '44444444A',
            'email' => 'maria.lopez@salud.test', 'password' => 'Paciente1234',
            'fecha_nacimiento' => '1958-02-03', 'telefono' => '600333444', 'rol' => User::ROL_PACIENTE,
            'numero_tarjeta_sanitaria' => 'AN0987654321', 'peso' => 64.0, 'altura' => 160,
            'alergias' => ['Ibuprofeno'],
        ]);

        $juan->historial()->createMany([
            ['medico_id' => $laura->id, 'fecha' => '2026-03-10', 'motivo_consulta' => 'Fiebre y dolor de garganta',
             'diagnostico' => 'Faringoamigdalitis vírica', 'tratamiento' => 'Paracetamol 1 g cada 8 h durante 5 días. Hidratación abundante.',
             'observaciones' => 'Alergia a penicilina: no se pautan betalactámicos.'],
            ['medico_id' => $laura->id, 'fecha' => '2026-07-22', 'motivo_consulta' => 'Revisión anual',
             'diagnostico' => 'Sobrepeso grado I (IMC 26,0)', 'tratamiento' => 'Dieta mediterránea y 150 min/semana de ejercicio aeróbico.',
             'observaciones' => 'Analítica general dentro de la normalidad.'],
            ['medico_id' => $carlos->id, 'fecha' => '2026-10-05', 'motivo_consulta' => 'Palpitaciones ocasionales',
             'diagnostico' => 'Extrasístoles ventriculares benignas', 'tratamiento' => 'Reducir cafeína. Sin tratamiento farmacológico.',
             'observaciones' => 'ECG y Holter de 24 h sin hallazgos relevantes.'],
        ]);

        $maria->historial()->createMany([
            ['medico_id' => $carlos->id, 'fecha' => '2026-01-18', 'motivo_consulta' => 'Control de tensión arterial',
             'diagnostico' => 'Hipertensión arterial esencial', 'tratamiento' => 'Enalapril 10 mg cada 24 h. Dieta baja en sal.',
             'observaciones' => 'Próximo control en 3 meses.'],
            ['medico_id' => $laura->id, 'fecha' => '2026-09-02', 'motivo_consulta' => 'Dolor lumbar',
             'diagnostico' => 'Lumbalgia mecánica', 'tratamiento' => 'Paracetamol 1 g cada 8 h si dolor. Calor local y ejercicios de estiramiento.',
             'observaciones' => 'Alergia a ibuprofeno: se evitan AINE.'],
        ]);
    }
}
