<?php

return [

    'required' => 'El campo :attribute es obligatorio.',
    'email' => 'Escribe un correo electrónico válido.',
    'date_format' => 'El campo :attribute no tiene un formato válido.',
    'enum' => 'El valor de :attribute no es válido.',
    'regex' => 'El formato de :attribute no es válido.',
    'string' => 'El campo :attribute debe ser texto.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'numeric' => 'El campo :attribute debe ser un número.',
    'decimal' => 'El campo :attribute admite hasta dos decimales.',
    'boolean' => 'El valor de :attribute no es válido.',
    'min' => [
        'numeric' => 'El campo :attribute debe ser :min o más.',
    ],
    'max' => [
        'numeric' => 'El campo :attribute debe ser :max o menos.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],

    'custom' => [
        'inicio' => ['required' => 'Elige un horario.'],
    ],

    'attributes' => [
        'inicio' => 'horario',
        'descripcion' => 'descripción',
        'duracion_minutos' => 'duración',
        'telefono' => 'teléfono',
        'email' => 'correo',
        'password' => 'contraseña',
    ],

];
