@php($titulo = $servicio->exists ? 'Editar servicio' : 'Nuevo servicio')
<x-layout :titulo="$titulo">
    <a href="{{ route('panel.servicios.index') }}" class="font-medium text-marca hover:underline">← Servicios</a>
    <h1 class="mt-4 text-3xl font-bold">{{ $titulo }}</h1>

    <form method="POST" class="mt-8 max-w-md space-y-5"
        action="{{ $servicio->exists ? route('panel.servicios.update', $servicio) : route('panel.servicios.store') }}">
        @csrf
        @if ($servicio->exists)
            @method('PUT')
        @endif
        <x-campo nombre="nombre" etiqueta="Nombre" :valor="$servicio->nombre" maxlength="100" />
        <x-campo nombre="descripcion" etiqueta="Descripción" :valor="$servicio->descripcion" maxlength="255" />
        <x-campo nombre="duracion_minutos" etiqueta="Duración en minutos" tipo="number" :valor="$servicio->duracion_minutos" min="5" />
        <x-campo nombre="precio" etiqueta="Precio en lempiras" tipo="number" :valor="$servicio->precio" min="0" step="0.01" />
        <button class="boton w-full">Guardar servicio</button>
    </form>
</x-layout>
