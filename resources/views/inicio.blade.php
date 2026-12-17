<x-layout titulo="Servicios">
    <h1 class="text-4xl font-bold">Reserva tu cita</h1>
    <p class="mt-3 max-w-xl text-lg text-slate-600">Elige un servicio y te mostramos los horarios libres.</p>

    <ul class="mt-10 divide-y divide-slate-200 border-y border-slate-200">
        @forelse ($servicios as $servicio)
            <li class="flex flex-col gap-4 py-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold">{{ $servicio->nombre }}</h2>
                    <p class="mt-1 text-slate-600">{{ $servicio->descripcion }}</p>
                    <p class="mt-2 font-medium">{{ $servicio->duracion_minutos }} min · L {{ number_format($servicio->precio, 2) }}</p>
                </div>
                <a href="{{ route('servicios.show', $servicio) }}" class="boton shrink-0">
                    Ver horarios<span class="sr-only"> de {{ $servicio->nombre }}</span>
                </a>
            </li>
        @empty
            <li class="py-10 text-slate-600">Todavía no hay servicios disponibles.</li>
        @endforelse
    </ul>
</x-layout>
