<?php

namespace Database\Factories;

use App\Models\Cita;
use App\Models\Servicio;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Cita> */
class CitaFactory extends Factory
{
    public function definition(): array
    {
        $inicio = now()->addDay()->setTime(10, 0);

        return [
            'servicio_id' => Servicio::factory(),
            'nombre' => fake()->name(),
            'correo' => fake()->safeEmail(),
            'telefono' => '5555-0100',
            'inicio' => $inicio,
            'fin' => $inicio->addHour(),
        ];
    }
}
