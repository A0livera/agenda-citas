<?php

namespace Tests\Feature;

use App\Models\Cita;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PanelServicioTest extends TestCase
{
    use RefreshDatabase;

    private const DATOS = [
        'nombre' => 'Manicura',
        'descripcion' => 'Limado y esmaltado.',
        'duracion_minutos' => 45,
        'precio' => '320.50',
    ];

    public function test_administrar_servicios_exige_iniciar_sesion(): void
    {
        $servicio = Servicio::factory()->create();

        $this->get(route('panel.servicios.index'))->assertRedirect(route('login'));
        $this->get(route('panel.servicios.create'))->assertRedirect(route('login'));
        $this->get(route('panel.servicios.edit', $servicio))->assertRedirect(route('login'));
        $this->post(route('panel.servicios.store'), self::DATOS)->assertRedirect(route('login'));
        $this->put(route('panel.servicios.update', $servicio), self::DATOS)->assertRedirect(route('login'));
        $this->patch(route('panel.servicios.activo', $servicio), ['activo' => 0])->assertRedirect(route('login'));

        $this->assertSame(1, Servicio::count());
        $this->assertSame('Corte de cabello', $servicio->fresh()->nombre);
        $this->assertTrue($servicio->fresh()->activo);
    }

    public function test_un_servicio_nuevo_se_puede_reservar(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('panel.servicios.create'))->assertOk();
        $this->post(route('panel.servicios.store'), self::DATOS)->assertRedirect(route('panel.servicios.index'));

        $this->assertDatabaseHas('servicios', [...self::DATOS, 'activo' => true]);
        $this->get(route('inicio'))->assertSee('Manicura');
    }

    public function test_cambiar_la_duracion_no_altera_las_citas_existentes(): void
    {
        $cita = Cita::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->get(route('panel.servicios.edit', $cita->servicio))->assertSee('value="Corte de cabello"', false);
        $this->put(route('panel.servicios.update', $cita->servicio), self::DATOS)
            ->assertRedirect(route('panel.servicios.index'));

        $this->assertSame(45, $cita->servicio->fresh()->duracion_minutos);
        $this->assertTrue($cita->fin->equalTo($cita->fresh()->fin));
    }

    public function test_desactivar_oculta_el_servicio_y_conserva_sus_citas(): void
    {
        $cita = Cita::factory()->create();
        $servicio = $cita->servicio;
        $this->actingAs(User::factory()->create());

        $this->patch(route('panel.servicios.activo', $servicio), ['activo' => 0]);

        $this->get(route('inicio'))->assertDontSee($servicio->descripcion);
        $this->get(route('servicios.show', $servicio))->assertNotFound();
        $this->get(route('citas.show', $cita->codigo))->assertOk()->assertSee($servicio->nombre);
        $this->get(route('panel.servicios.index'))->assertSee($servicio->nombre)->assertSee('Inactivo');

        $this->patch(route('panel.servicios.activo', $servicio), ['activo' => 1]);

        $this->get(route('servicios.show', $servicio))->assertOk();
    }

    #[DataProvider('datosInvalidos')]
    public function test_rechaza_datos_invalidos(string $campo, mixed $valor): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('panel.servicios.store'), [...self::DATOS, $campo => $valor])
            ->assertSessionHasErrors($campo);

        $this->assertSame(0, Servicio::count());
    }

    public static function datosInvalidos(): array
    {
        return [
            'sin nombre' => ['nombre', ''],
            'sin descripción' => ['descripcion', ''],
            'duración demasiado corta' => ['duracion_minutos', 0],
            'más larga que cualquier tramo de atención' => ['duracion_minutos', 241],
            'precio negativo' => ['precio', -1],
            'precio con tres decimales' => ['precio', '10.555'],
        ];
    }
}
