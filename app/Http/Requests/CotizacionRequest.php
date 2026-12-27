<?php

namespace App\Http\Requests;

class CotizacionRequest extends SolicitudRequest
{
    protected function ownRules(): array
    {
        return [
            'system_type' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'budget' => ['nullable', 'string', 'max:100'],
            'additional_info' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function confirmation(): string
    {
        return 'Recibimos tu solicitud de cotización. Te contactaremos para conocer mejor el proyecto.';
    }
}
