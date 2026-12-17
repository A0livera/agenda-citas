<?php

namespace Tests\Feature;

use App\Enums\EstadoCita;
use App\Models\Cita;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_panel_exige_iniciar_sesion(): void
    {
        $cita = Cita::factory()->create();

        $this->get(route('panel'))->assertRedirect(route('login'));
        $this->patch(route('panel.citas.update', $cita), ['estado' => 'confirmada'])->assertRedirect(route('login'));

        $this->assertSame(EstadoCita::Pendiente, $cita->fresh()->estado);
    }

    public function test_permite_entrar_y_salir(): void
    {
        $usuario = User::factory()->create();

        $this->post(route('login'), ['email' => $usuario->email, 'password' => 'incorrecta'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login'), ['email' => $usuario->email, 'password' => 'password'])->assertRedirect(route('panel'));
        $this->assertAuthenticatedAs($usuario);

        $this->post(route('logout'))->assertRedirect(route('inicio'));
        $this->assertGuest();
    }

    public function test_filtra_por_estado_y_oculta_las_citas_pasadas(): void
    {
        Cita::factory()->create(['nombre' => 'Persona pendiente']);
        Cita::factory()->create(['nombre' => 'Persona confirmada', 'estado' => EstadoCita::Confirmada]);
        Cita::factory()->create(['nombre' => 'Persona pasada', 'inicio' => now()->subDays(2), 'fin' => now()->subDays(2)->addHour()]);

        $this->actingAs(User::factory()->create());

        $this->get(route('panel'))->assertSee('Persona pendiente')->assertSee('Persona confirmada')->assertDontSee('Persona pasada');
        $this->get(route('panel', ['estado' => 'confirmada']))->assertSee('Persona confirmada')->assertDontSee('Persona pendiente');
    }

    #[DataProvider('cambiosDeEstado')]
    public function test_solo_permite_cambios_de_estado_validos(EstadoCita $actual, EstadoCita $nuevo, bool $permitido): void
    {
        $cita = Cita::factory()->create(['estado' => $actual]);

        $this->actingAs(User::factory()->create())
            ->patch(route('panel.citas.update', $cita), ['estado' => $nuevo->value]);

        $this->assertSame($permitido ? $nuevo : $actual, $cita->fresh()->estado);
    }

    public static function cambiosDeEstado(): array
    {
        return [
            'confirmar una pendiente' => [EstadoCita::Pendiente, EstadoCita::Confirmada, true],
            'cancelar una pendiente' => [EstadoCita::Pendiente, EstadoCita::Cancelada, true],
            'cancelar una confirmada' => [EstadoCita::Confirmada, EstadoCita::Cancelada, true],
            'devolver a pendiente' => [EstadoCita::Confirmada, EstadoCita::Pendiente, false],
            'reactivar una cancelada' => [EstadoCita::Cancelada, EstadoCita::Confirmada, false],
        ];
    }

    public function test_los_datos_de_demostracion_se_cargan(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'demo@example.com']);
        $this->assertGreaterThan(0, Cita::count());
    }
}
