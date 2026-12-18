<x-layout titulo="Administrar servicios">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-bold">Servicios</h1>
        <a href="{{ route('panel.servicios.create') }}" class="boton">Nuevo servicio</a>
    </div>
    <x-error campo="activo" />

    <ul class="mt-8 divide-y divide-slate-200 border-y border-slate-200">
        @forelse ($servicios as $servicio)
            <li class="flex flex-col gap-4 py-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0 wrap-anywhere">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="text-xl font-semibold">{{ $servicio->nombre }}</h2>
                        @unless ($servicio->activo)
                            <span class="rounded-full bg-slate-200 px-3 py-0.5 text-sm font-medium text-slate-800">Inactivo</span>
                        @endunless
                    </div>
                    <p class="mt-1 text-slate-600">{{ $servicio->descripcion }}</p>
                    <p class="mt-2 font-medium">{{ $servicio->duracion_minutos }} min · L {{ number_format($servicio->precio, 2) }}</p>
                </div>
                <div class="flex shrink-0 gap-2">
                    <a href="{{ route('panel.servicios.edit', $servicio) }}" class="boton-borde text-sm">
                        Editar<span class="sr-only"> {{ $servicio->nombre }}</span>
                    </a>
                    <form method="POST" action="{{ route('panel.servicios.activo', $servicio) }}">
                        @csrf
                        @method('PATCH')
                        <button name="activo" value="{{ $servicio->activo ? 0 : 1 }}" class="boton-borde text-sm">
                            {{ $servicio->activo ? 'Desactivar' : 'Activar' }}<span class="sr-only"> {{ $servicio->nombre }}</span>
                        </button>
                    </form>
                </div>
            </li>
        @empty
            <li class="py-10 text-slate-600">Todavía no hay servicios. Crea el primero para empezar a recibir citas.</li>
        @endforelse
    </ul>
</x-layout>
