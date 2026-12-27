<?php

namespace App\Http\Requests;

class ContactoRequest extends SolicitudRequest
{
    protected function ownRules(): array
    {
        return [
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    public function confirmation(): string
    {
        return 'Recibimos tu consulta. Te responderemos con los datos que nos dejaste.';
    }
}
