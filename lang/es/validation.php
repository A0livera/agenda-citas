<?php

return [

    'required' => 'El campo :attribute es obligatorio.',
    'email' => 'Escribe un correo electrónico válido.',
    'date_format' => 'El campo :attribute no tiene un formato válido.',
    'enum' => 'El valor de :attribute no es válido.',
    'regex' => 'El formato de :attribute no es válido.',
    'string' => 'El campo :attribute debe ser texto.',
    'max' => [
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],

    'custom' => [
        'inicio' => ['required' => 'Elige un horario.'],
    ],

    'attributes' => [
        'inicio' => 'horario',
        'telefono' => 'teléfono',
        'email' => 'correo',
        'password' => 'contraseña',
    ],

];
