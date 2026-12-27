<?php

// Valores iniciales de contacto. Se leen al sembrar; después se editan desde el panel.
return [
    'contacto' => [
        'correo' => env('CONTACTO_CORREO'),
        'telefono' => env('CONTACTO_TELEFONO'),
    ],
];
