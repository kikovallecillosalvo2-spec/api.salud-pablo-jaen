<?php

// Mensajes de validación en español para las reglas que usa la API.
return [
    'after_or_equal' => 'El campo :attribute debe ser una fecha posterior o igual a :date.',
    'array' => 'El campo :attribute debe ser una lista.',
    'before' => 'El campo :attribute debe ser una fecha anterior a :date.',
    'before_or_equal' => 'El campo :attribute debe ser una fecha anterior o igual a :date.',
    'between' => ['numeric' => 'El campo :attribute debe estar entre :min y :max.'],
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'date' => 'El campo :attribute no es una fecha válida.',
    'distinct' => 'El campo :attribute tiene un valor duplicado.',
    'email' => 'El campo :attribute debe ser un correo electrónico válido.',
    'in' => 'El valor de :attribute no es válido.',
    'max' => ['string' => 'El campo :attribute no puede tener más de :max caracteres.', 'numeric' => 'El campo :attribute no puede ser mayor que :max.'],
    'min' => ['string' => 'El campo :attribute debe tener al menos :min caracteres.'],
    'numeric' => 'El campo :attribute debe ser un número.',
    'password' => [
        'letters' => 'El campo :attribute debe contener al menos una letra.',
        'numbers' => 'El campo :attribute debe contener al menos un número.',
    ],
    'present' => 'El campo :attribute debe estar presente.',
    'regex' => 'El formato de :attribute no es válido.',
    'required' => 'El campo :attribute es obligatorio.',
    'required_if' => 'El campo :attribute es obligatorio cuando :other es :value.',
    'required_without' => 'El campo :attribute es obligatorio cuando no se envía :values.',
    'string' => 'El campo :attribute debe ser un texto.',
    'unique' => 'El :attribute ya está registrado.',

    'attributes' => [
        'name' => 'nombre', 'apellidos' => 'apellidos', 'dni' => 'DNI', 'email' => 'correo electrónico',
        'password' => 'contraseña', 'fecha_nacimiento' => 'fecha de nacimiento', 'telefono' => 'teléfono',
        'rol' => 'rol', 'numero_tarjeta_sanitaria' => 'número de tarjeta sanitaria', 'peso' => 'peso',
        'altura' => 'altura', 'alergias' => 'alergias', 'alergias.*' => 'alergia', 'numero_colegiado' => 'número de colegiado',
        'especialidad' => 'especialidad', 'fecha' => 'fecha', 'motivo_consulta' => 'motivo de consulta',
        'diagnostico' => 'diagnóstico', 'tratamiento' => 'tratamiento', 'observaciones' => 'observaciones',
        'desde' => 'desde', 'hasta' => 'hasta',
    ],
    'values' => ['rol' => ['medico' => 'médico']],
];
