<?php

namespace Database\Factories;

use App\Models\Servicio;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Servicio> */
class ServicioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => 'Corte de cabello',
            'descripcion' => 'Servicio de prueba',
            'duracion_minutos' => 60,
            'precio' => 250,
            'activo' => true,
        ];
    }
}
