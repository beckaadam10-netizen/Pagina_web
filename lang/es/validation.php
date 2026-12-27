<?php

return [
    'required' => 'Completa este campo.',
    'string' => 'Escribe un texto válido.',
    'integer' => 'Elige una opción válida.',
    'exists' => 'Elige una opción de la lista.',
    'email' => 'Escribe un correo como nombre@empresa.com.',
    'regex' => 'Revisa el formato de este campo.',
    'max' => ['string' => 'Usa como máximo :max caracteres.'],

    'custom' => [
        'phone' => ['regex' => 'Escribe un teléfono con números, con o sin código de país.'],
        'product_id' => ['required' => 'Elige un producto.'],
    ],
];
