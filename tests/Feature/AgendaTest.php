<?php

namespace Tests\Feature;

use App\Enums\EstadoCita;
use App\Models\Cita;
use App\Models\Servicio;
use App\Services\Agenda;
use App\Services\HorarioNoDisponible;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaTest extends TestCase
{
    use RefreshDatabase;

    private CarbonImmutable $lunes;

    protected function setUp(): void
    {
        parent::setUp();

        $this->lunes = CarbonImmutable::parse('2027-01-04');
        $this->travelTo($this->lunes->setTime(8, 0));

        config([
            'agenda.horario' => [0 => [], 1 => [['09:00', '12:00'], ['13:00', '15:00']], 2 => [['09:00', '12:00']], 3 => [], 4 => [], 5 => [], 6 => []],
            'agenda.intervalo_minutos' => 30,
            'agenda.horas_minimas' => 2,
            'agenda.dias_maximos' => 30,
        ]);
    }

    public function test_respeta_la_duracion_el_cierre_y_las_horas_minimas(): void
    {
        // Son las 8:00, así que lo primero que se puede reservar es a las 10:00.
        $this->assertSame(['10:00', '10:30', '11:00', '13:00', '13:30', '14:00'], $this->horas($this->lunes));
    }

    public function test_un_dia_cerrado_no_tiene_horarios(): void
    {
        $this->assertSame([], $this->horas($this->lunes->addDays(6)));
    }

    public function test_no_ofrece_fechas_pasadas_ni_demasiado_lejanas(): void
    {
        $this->assertSame([], $this->horas($this->lunes->subWeek()));
        $this->assertNotSame([], $this->horas($this->lunes->addWeeks(4)));
        $this->assertSame([], $this->horas($this->lunes->addWeeks(5)));
    }

    public function test_una_cita_bloquea_los_horarios_con_los_que_se_cruza(): void
    {
        $this->citaElMartes('10:00', '11:00');

        // 9:00 termina justo cuando empieza la otra, y 11:00 empieza cuando acaba.
        $this->assertSame(['09:00', '11:00'], $this->horas($this->lunes->addDay()));
    }

    public function test_una_cita_cancelada_libera_su_horario(): void
    {
        $this->citaElMartes('10:00', '11:00', EstadoCita::Cancelada);

        $this->assertContains('10:00', $this->horas($this->lunes->addDay()));
    }

    public function test_no_se_puede_reservar_dos_veces_el_mismo_horario(): void
    {
        $agenda = app(Agenda::class);
        $servicio = Servicio::factory()->create();
        $inicio = $this->lunes->addDay()->setTime(9, 0);
        $cliente = ['nombre' => 'Eva', 'correo' => 'eva@example.com', 'telefono' => '5555-0100'];

        $agenda->reservar($servicio, $inicio, $cliente);

        $this->expectException(HorarioNoDisponible::class);
        $agenda->reservar($servicio, $inicio, $cliente);
    }

    /** @return array<int, string> */
    private function horas(CarbonImmutable $fecha): array
    {
        $servicio = Servicio::factory()->create(['duracion_minutos' => 60]);

        return app(Agenda::class)->horariosLibres($servicio, $fecha)
            ->map(fn (CarbonImmutable $hora) => $hora->format('H:i'))
            ->all();
    }

    private function citaElMartes(string $inicio, string $fin, EstadoCita $estado = EstadoCita::Pendiente): void
    {
        $martes = $this->lunes->addDay();

        Cita::factory()->create([
            'inicio' => $martes->setTimeFromTimeString($inicio),
            'fin' => $martes->setTimeFromTimeString($fin),
            'estado' => $estado,
        ]);
    }
}
