<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines (Spanish - basic)
    |--------------------------------------------------------------------------
    |
    | Este archivo contiene los mensajes predeterminados de validación en
    | español. Puedes ampliarlo o ajustar las claves que necesites.
    |
    */

    'accepted'             => 'El campo :attribute debe ser aceptado.','required'             => 'El campo :attribute es obligatorio.',
    'email'                => 'El campo :attribute debe ser una dirección de correo válida.',
    'max'                  => [
        'string'  => 'El campo :attribute no puede tener más de :max caracteres.',
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'file'    => 'El archivo :attribute no puede pesar más de :max kilobytes.',
        'array'   => 'El campo :attribute no puede tener más de :max elementos.',
    ],
    'min' => [
        'string'  => 'El campo :attribute debe tener al menos :min caracteres.',
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'file'    => 'El archivo :attribute debe pesar al menos :min kilobytes.',
        'array'   => 'El campo :attribute debe tener al menos :min elementos.',
    ],

    'numeric'              => 'El campo :attribute debe ser un número.',
    'string'               => 'El campo :attribute debe ser una cadena de texto.',
    'max'                  => 'El campo :attribute no puede ser mayor que :max.',

    'between' => [
        'numeric' => 'El campo :attribute debe estar entre :min y :max.',
        'file'    => 'El archivo :attribute debe pesar entre :min y :max kilobytes.',
        'string'  => 'El campo :attribute debe tener entre :min y :max caracteres.',
        'array'   => 'El campo :attribute debe tener entre :min y :max elementos.',
    ],

    'confirmed' => 'La confirmación de :attribute no coincide.',
    'unique'    => 'El valor de :attribute ya se encuentra registrado.',
    'telefono.regex' => 'El campo :attribute sólo puede contener números.',


    'attributes' => [
        'nombre' => 'nombre',
        'apellido' => 'apellido',
        'email' => 'correo electrónico',
        'telefono' => 'teléfono',
        'comuna' => 'comuna',
        'mensaje' => 'mensaje',
        'servicio' => 'servicio',
    ],
];
