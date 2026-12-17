<?php

namespace Tests\Feature;

use App\Enums\EstadoCita;
use App\Models\Cita;
use App\Models\Servicio;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservarCitaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2027-01-04 08:00')); // lunes
    }

    public function test_la_portada_solo_muestra_servicios_activos(): void
    {
        Servicio::factory()->create(['nombre' => 'Visible']);
        $oculto = Servicio::factory()->create(['nombre' => 'Oculto', 'activo' => false]);

        $this->get('/')->assertOk()->assertSee('Visible')->assertDontSee('Oculto');
        $this->get(route('servicios.show', $oculto))->assertNotFound();
        $this->post(route('citas.store', $oculto), $this->datos())->assertForbidden();
    }

    public function test_una_persona_puede_solicitar_una_cita(): void
    {
        $servicio = Servicio::factory()->create(['duracion_minutos' => 60]);

        $respuesta = $this->post(route('citas.store', $servicio), $this->datos());

        $cita = Cita::sole();
        $respuesta->assertRedirect(route('citas.show', $cita->codigo));
        $this->assertSame(EstadoCita::Pendiente, $cita->estado);
        $this->assertSame('2027-01-05 11:00', $cita->fin->format('Y-m-d H:i'));
        $this->get(route('citas.show', $cita->codigo))->assertOk()->assertSee('martes 5 de enero de 2027');
    }

    public function test_avisa_si_el_horario_ya_fue_ocupado(): void
    {
        $servicio = Servicio::factory()->create();

        $this->post(route('citas.store', $servicio), $this->datos());
        $this->post(route('citas.store', $servicio), $this->datos())->assertSessionHasErrors('inicio');

        $this->assertSame(1, Cita::count());
    }

    public function test_rechaza_un_horario_fuera_de_la_agenda(): void
    {
        $servicio = Servicio::factory()->create();

        foreach (['2027-01-05 03:00', '2027-01-05 10:07', '2027-01-03 10:00'] as $inicio) {
            $this->post(route('citas.store', $servicio), $this->datos(['inicio' => $inicio]))
                ->assertSessionHasErrors('inicio');
        }

        $this->assertSame(0, Cita::count());
    }

    public function test_valida_los_datos_en_espanol(): void
    {
        $this->post(route('citas.store', Servicio::factory()->create()), ['correo' => 'no-es-correo', 'telefono' => 'abc'])
            ->assertSessionHasErrors([
                'inicio' => 'Elige un horario.',
                'nombre' => 'El campo nombre es obligatorio.',
                'correo' => 'Escribe un correo electrónico válido.',
                'telefono' => 'El formato de teléfono no es válido.',
            ]);
    }

    public function test_una_fecha_invalida_en_la_url_no_rompe_la_pagina(): void
    {
        $servicio = Servicio::factory()->create();

        $this->get(route('servicios.show', [$servicio, 'fecha' => 'mañana']))->assertOk()->assertSee('martes 5 de enero');
        $this->get(route('servicios.show', $servicio).'?fecha[]=x')->assertOk();
    }

    public function test_la_persona_puede_cancelar_una_cita_futura(): void
    {
        $cita = Cita::factory()->create();

        $this->patch(route('citas.cancelar', $cita->codigo))->assertSessionHasNoErrors();

        $this->assertSame(EstadoCita::Cancelada, $cita->fresh()->estado);
    }

    public function test_no_se_puede_cancelar_una_cita_pasada(): void
    {
        $cita = Cita::factory()->create(['inicio' => now()->subHour(), 'fin' => now()]);

        $this->patch(route('citas.cancelar', $cita->codigo))->assertSessionHasErrors('cita');

        $this->assertSame(EstadoCita::Pendiente, $cita->fresh()->estado);
    }

    public function test_una_cita_no_se_encuentra_por_su_id(): void
    {
        $cita = Cita::factory()->create();

        $this->get('/citas/'.$cita->id)->assertNotFound();
    }

    private function datos(array $cambios = []): array
    {
        return array_merge([
            'inicio' => '2027-01-05 10:00',
            'nombre' => 'Eva Prueba',
            'correo' => 'eva@example.com',
            'telefono' => '5555-0100',
        ], $cambios);
    }
}
