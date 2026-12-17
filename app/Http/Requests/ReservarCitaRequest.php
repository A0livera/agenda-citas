<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservarCitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('servicio')->activo;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'inicio' => ['required', 'date_format:Y-m-d H:i'],
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'email', 'max:150'],
            'telefono' => ['required', 'string', 'max:20', 'regex:/^[0-9+()\s-]{8,20}$/'],
        ];
    }
}
