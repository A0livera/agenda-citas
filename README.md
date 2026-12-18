# Agenda de citas

[![Pruebas](https://github.com/A0livera/agenda-citas/actions/workflows/pruebas.yml/badge.svg)](https://github.com/A0livera/agenda-citas/actions/workflows/pruebas.yml)

Aplicación web para reservar citas en línea. La persona elige un servicio, ve solo los horarios libres y solicita su cita; el negocio la confirma o la cancela desde un panel.

**[Probar la demostración en línea](https://agenda-citas-inmv.onrender.com)**. Si lleva un rato sin visitas, puede tardar cerca de un minuto en abrir.

Es un proyecto de demostración: el negocio, los clientes y las citas son ficticios.

![Página para elegir horario y escribir los datos](docs/reservar.jpg)

![Panel con las próximas citas](docs/panel.jpg)

![Lista de servicios con botones para editarlos y desactivarlos](docs/servicios.jpg)

## Qué hace

- Calcula los horarios libres según la duración del servicio, el horario de atención y las citas que ya existen.
- Evita que dos personas reserven el mismo horario a la vez.
- Da a cada cita un enlace privado para consultarla o cancelarla, sin crear una cuenta.
- Avisa por correo al recibir, confirmar o cancelar una cita.
- Permite filtrar, confirmar y cancelar citas desde un panel con inicio de sesión.
- Permite crear, editar y desactivar servicios desde el mismo panel, sin perder las citas ya reservadas.

## Tecnologías

Laravel 13, PHP 8.4, Blade, Tailwind CSS 4, SQLite, PHPUnit y GitHub Actions.

## Cómo probarlo

Necesitas PHP 8.4, Composer y Node.js.

```bash
git clone https://github.com/A0livera/agenda-citas.git
cd agenda-citas
composer setup
php artisan db:seed
php artisan serve
```

Abre <http://localhost:8000>. Para entrar al panel usa `demo@example.com` y la contraseña `password`. Esa cuenta es solo para uso local: los datos de demostración no se cargan en producción, salvo en la demostración en línea.

Los correos no salen de tu equipo: se escriben en `storage/logs/laravel.log`. Para procesarlos, ejecuta en otra terminal:

```bash
php artisan queue:work
```

## Demostración en línea

El repositorio incluye lo necesario para publicar una demostración gratuita en [Render](https://render.com): `Dockerfile` y `render.yaml`. Cada arranque crea una base nueva con datos ficticios, y los correos no se envían. No sirve para guardar citas reales.

## Cómo está organizado

| Archivo | Qué contiene |
| --- | --- |
| [`app/Services/Agenda.php`](app/Services/Agenda.php) | Cálculo de horarios libres y reserva |
| [`app/Enums/EstadoCita.php`](app/Enums/EstadoCita.php) | Estados de una cita y cambios permitidos |
| [`config/agenda.php`](config/agenda.php) | Horario de atención y límites para reservar |
| [`tests/Feature`](tests/Feature) | Pruebas de la agenda, las reservas, los avisos y el panel |

### Tres decisiones de diseño

**Un solo cálculo de disponibilidad.** La lista que ve el cliente y la reserva usan el mismo método, así que no pueden contradecirse.

**Un candado al reservar.** La disponibilidad se vuelve a comprobar dentro de un `Cache::lock`. Si dos personas envían el formulario a la vez, la segunda recibe un aviso y elige otro horario.

**Correos en segundo plano.** Los avisos se envían desde una cola, así que un servidor de correo lento no retrasa la página.

## Pruebas

```bash
php artisan test
```

## Ideas para continuar

- Recordatorio por correo un día antes de la cita
- Varias personas atendiendo a la vez
- Administrar el horario de atención desde el panel

## Licencia

[MIT](LICENSE)
