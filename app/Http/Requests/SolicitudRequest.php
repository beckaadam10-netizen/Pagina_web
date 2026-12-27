<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class SolicitudRequest extends FormRequest
{
    abstract protected function ownRules(): array;

    abstract public function confirmation(): string;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{6,30}$/'],
            ...$this->ownRules(),
        ];
    }

    /** El campo «website» está oculto: solo lo completan los robots. */
    public function isSpam(): bool
    {
        return $this->filled('website');
    }
}
