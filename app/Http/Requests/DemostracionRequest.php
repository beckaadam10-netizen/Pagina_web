<?php

namespace App\Http\Requests;

use App\Enums\PublicationStatus;
use Illuminate\Validation\Rule;

class DemostracionRequest extends SolicitudRequest
{
    protected function ownRules(): array
    {
        return [
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->where('status', PublicationStatus::Published->value)->whereNull('deleted_at')],
            'message' => ['nullable', 'string', 'max:5000'],
            'availability' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function confirmation(): string
    {
        return 'Recibimos tu solicitud de demostración. Te contactaremos para coordinar cuándo mostrarte el sistema.';
    }
}
