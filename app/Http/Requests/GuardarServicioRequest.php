<?php

namespace App\Http\Requests;

use App\Services\Agenda;
use Illuminate\Foundation\Http\FormRequest;

class GuardarServicioRequest extends FormRequest
{
    /** @return array<string, array<int, string>> */
    public function rules(Agenda $agenda): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['required', 'string', 'max:255'],
            // Un servicio más largo que cualquier tramo nunca tendría horarios.
            'duracion_minutos' => ['required', 'integer', 'min:5', 'max:'.$agenda->duracionMaxima()],
            'precio' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999.99'],
        ];
    }
}
