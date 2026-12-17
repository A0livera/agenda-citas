{{-- No incluye el nombre de la persona: el formulario es público y alguien
     podría usarlo para enviar texto propio a correos ajenos. --}}
<x-mail::message>
# {{ $titulo }}

**Servicio:** {{ $cita->servicio->nombre }}<br>
**Fecha:** {{ $cita->inicio->translatedFormat('l j \d\e F \d\e Y') }}<br>
**Hora:** {{ $cita->inicio->format('H:i') }} a {{ $cita->fin->format('H:i') }}

{{ $mensaje }}

@if ($estado === App\Enums\EstadoCita::Cancelada)
<x-mail::button :url="route('servicios.show', $cita->servicio)">Elegir otro horario</x-mail::button>
@else
<x-mail::button :url="route('citas.show', $cita->codigo)">Ver o cancelar mi cita</x-mail::button>
@endif
</x-mail::message>
