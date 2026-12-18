<?php

namespace Database\Seeders;

use App\Enums\EstadoCita;
use App\Models\Cita;
use App\Models\Servicio;
use App\Models\User;
use App\Services\Agenda;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Datos ficticios para probar la aplicación en local.
     */
    public function run(Agenda $agenda): void
    {
        // La cuenta tiene una contraseña pública: solo vale para una demostración.
        if (app()->isProduction() && ! config('agenda.demostracion')) {
            throw new RuntimeException('Los datos de demostración no se cargan en producción.');
        }

        User::factory()->create([
            'name' => 'Cuenta de demostración',
            'email' => 'demo@example.com',
        ]);

        $servicios = collect([
            ['Corte de cabello', 'Lavado, corte y secado.', 30, 250],
            ['Peinado para evento', 'Peinado con prueba de estilo previa.', 60, 600],
            ['Color completo', 'Aplicación de color y tratamiento hidratante.', 120, 1400],
            ['Arreglo de barba', 'Perfilado con navaja y toalla caliente.', 30, 180],
        ])->map(fn (array $s) => Servicio::create([
            'nombre' => $s[0],
            'descripcion' => $s[1],
            'duracion_minutos' => $s[2],
            'precio' => $s[3],
        ]));

        // Reparte algunas citas en los próximos días, siempre en horarios libres.
        for ($i = 0; $i < 12; $i++) {
            $servicio = $servicios[$i % $servicios->count()];
            $libres = $agenda->horariosLibres($servicio, now()->addDays(1 + intdiv($i, 2))->startOfDay());

            if ($libres->isEmpty()) {
                continue;
            }

            $inicio = $libres->random();

            Cita::factory()->for($servicio)->create([
                'inicio' => $inicio,
                'fin' => $inicio->addMinutes($servicio->duracion_minutos),
                'estado' => fake()->randomElement([EstadoCita::Pendiente, EstadoCita::Confirmada]),
            ]);
        }
    }
}
