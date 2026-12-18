<?php

namespace Tests\Feature;

use App\Models\Cita;
use App\Services\Agenda;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class DemostracionTest extends TestCase
{
    use RefreshDatabase;

    public function test_en_produccion_no_se_cargan_datos_ficticios(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->expectException(RuntimeException::class);

        (new DatabaseSeeder)->run(app(Agenda::class));
    }

    public function test_la_demostracion_si_los_carga_en_produccion(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        config(['agenda.demostracion' => true]);

        (new DatabaseSeeder)->run(app(Agenda::class));

        $this->assertGreaterThan(0, Cita::count());
    }

    public function test_la_portada_ofrece_whatsapp_si_esta_configurado(): void
    {
        $this->get(route('inicio'))->assertSee('href="https://wa.me/'.config('agenda.whatsapp').'?text=', false);

        config(['agenda.whatsapp' => '']);
        $this->get(route('inicio'))->assertDontSee('wa.me');
    }

    public function test_solo_la_demostracion_muestra_el_aviso_y_la_cuenta(): void
    {
        $this->get(route('inicio'))->assertDontSee('Demostración pública');
        $this->get(route('login'))->assertDontSee('demo@example.com');

        config(['agenda.demostracion' => true]);

        $this->get(route('inicio'))->assertSee('Demostración pública');
        $this->get(route('login'))->assertSee('demo@example.com');
    }

    public function test_detras_de_un_proxy_de_confianza_los_enlaces_usan_https(): void
    {
        $this->get('/', ['X-Forwarded-Proto' => 'https'])->assertDontSee('href="https://localhost', false);

        config(['trustedproxy.proxies' => '*']);

        $this->get('/', ['X-Forwarded-Proto' => 'https'])->assertSee('href="https://localhost', false);
    }
}
