<x-layout :titulo="$servicio->nombre">
    <a href="{{ route('inicio') }}" class="font-medium text-marca hover:underline">← Todos los servicios</a>
    <h1 class="mt-4 text-3xl font-bold">{{ $servicio->nombre }}</h1>
    <p class="mt-2 text-slate-600">{{ $servicio->duracion_minutos }} min · L {{ number_format($servicio->precio, 2) }}</p>

    <form method="GET" class="mt-8 flex max-w-sm items-end gap-3">
        <div class="flex-1">
            <label for="fecha" class="font-medium">Fecha</label>
            <input id="fecha" name="fecha" type="date" required class="campo"
                value="{{ $fecha->toDateString() }}" min="{{ today()->toDateString() }}" max="{{ $ultimaFecha->toDateString() }}">
        </div>
        <button class="boton-borde">Ver horarios</button>
    </form>

    <form method="POST" action="{{ route('citas.store', $servicio) }}" class="mt-8">
        @csrf
        <fieldset>
            <legend class="text-xl font-semibold first-letter:uppercase">{{ $fecha->translatedFormat('l j \d\e F') }}</legend>
            <x-error campo="inicio" />

            @if ($horarios->isEmpty())
                <p class="mt-4 text-slate-600">No hay horarios libres este día. Prueba con otra fecha.</p>
            @else
                <div class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-6">
                    @foreach ($horarios as $hora)
                        <label class="cursor-pointer rounded-lg border border-slate-300 bg-white py-2.5 text-center font-medium hover:border-marca has-checked:border-marca has-checked:bg-marca has-checked:text-white has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-marca">
                            <input type="radio" name="inicio" required class="sr-only"
                                value="{{ $hora->format('Y-m-d H:i') }}" @checked(old('inicio') === $hora->format('Y-m-d H:i'))>
                            {{ $hora->format('H:i') }}
                        </label>
                    @endforeach
                </div>
            @endif
        </fieldset>

        @if ($horarios->isNotEmpty())
            <div class="mt-10 max-w-md space-y-5">
                <h2 class="text-xl font-semibold">Tus datos</h2>
                <x-campo nombre="nombre" etiqueta="Nombre" maxlength="100" autocomplete="name" />
                <x-campo nombre="correo" etiqueta="Correo electrónico" tipo="email" maxlength="150" autocomplete="email" />
                <x-campo nombre="telefono" etiqueta="Teléfono" tipo="tel" maxlength="20" autocomplete="tel" />
                <button class="boton w-full">Solicitar cita</button>
            </div>
        @endif
    </form>
</x-layout>
