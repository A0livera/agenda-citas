<?php

namespace Tests\Feature;

use App\Enums\EstadoCita;
use App\Mail\AvisoCita;
use App\Models\Cita;
use App\Models\Servicio;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AvisoCitaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        $this->travelTo(CarbonImmutable::parse('2027-01-04 08:00')); // lunes
    }

    public function test_avisa_al_recibir_una_solicitud(): void
    {
        $datos = [
            'inicio' => '2027-01-05 10:00',
            'nombre' => 'Eva Prueba',
            'correo' => 'eva@example.com',
            'telefono' => '5555-0100',
        ];
        $servicio = Servicio::factory()->create();

        $this->post(route('citas.store', $servicio), $datos);
        $this->post(route('citas.store', $servicio), $datos)->assertSessionHasErrors('inicio');

        // El segundo intento falla porque el horario ya está ocupado: no avisa.
        Mail::assertQueuedCount(1);
        $this->assertAvisado('eva@example.com', EstadoCita::Pendiente);
    }

    #[DataProvider('cambiosDelPanel')]
    public function test_avisa_cuando_el_panel_cambia_el_estado(EstadoCita $nuevo): void
    {
        $cita = Cita::factory()->create(['correo' => 'eva@example.com']);

        $this->actingAs(User::factory()->create())
            ->patch(route('panel.citas.update', $cita), ['estado' => $nuevo->value]);

        Mail::assertQueuedCount(1);
        $this->assertAvisado('eva@example.com', $nuevo);
    }

    public static function cambiosDelPanel(): array
    {
        return [
            'confirmar' => [EstadoCita::Confirmada],
            'cancelar' => [EstadoCita::Cancelada],
        ];
    }

    public function test_avisa_cuando_la_persona_cancela(): void
    {
        $cita = Cita::factory()->create(['correo' => 'eva@example.com']);

        $this->patch(route('citas.cancelar', $cita->codigo));

        $this->assertAvisado('eva@example.com', EstadoCita::Cancelada);
    }

    public function test_un_cambio_no_permitido_no_avisa(): void
    {
        $cita = Cita::factory()->create(['estado' => EstadoCita::Cancelada]);

        $this->actingAs(User::factory()->create())
            ->patch(route('panel.citas.update', $cita), ['estado' => 'confirmada'])
            ->assertSessionHasErrors('estado');

        Mail::assertNothingOutgoing();
    }

    public function test_el_correo_muestra_los_datos_de_la_cita(): void
    {
        $cita = Cita::factory()->create(['nombre' => 'Texto ajeno']);

        (new AvisoCita($cita, EstadoCita::Confirmada))
            ->assertHasSubject('Tu cita está confirmada')
            ->assertSeeInHtml('martes 5 de enero de 2027')
            ->assertSeeInHtml('10:00 a 11:00')
            ->assertSeeInHtml(route('citas.show', $cita->codigo))
            ->assertDontSeeInHtml('Texto ajeno');

        (new AvisoCita($cita, EstadoCita::Cancelada))
            ->assertHasSubject('Tu cita fue cancelada')
            ->assertSeeInHtml(route('servicios.show', $cita->servicio));
    }

    private function assertAvisado(string $correo, EstadoCita $estado): void
    {
        Mail::assertQueued(
            AvisoCita::class,
            fn (AvisoCita $aviso) => $aviso->hasTo($correo) && $aviso->estado === $estado
        );
    }
}
