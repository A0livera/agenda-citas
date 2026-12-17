<x-layout titulo="Tu cita">
    <div class="flex flex-wrap items-center gap-4">
        <h1 class="text-3xl font-bold">Tu cita</h1>
        <x-estado :estado="$cita->estado" />
    </div>
    <x-error campo="cita" />

    <dl class="mt-8 max-w-lg divide-y divide-slate-200 border-y border-slate-200">
        @foreach ([
            'Servicio' => $cita->servicio->nombre,
            'Fecha' => $cita->inicio->translatedFormat('l j \d\e F \d\e Y'),
            'Hora' => $cita->inicio->format('H:i').' a '.$cita->fin->format('H:i'),
            'A nombre de' => $cita->nombre,
        ] as $dato => $valor)
            <div class="flex justify-between gap-6 py-4">
                <dt class="text-slate-600">{{ $dato }}</dt>
                <dd class="text-right font-medium">{{ $valor }}</dd>
            </div>
        @endforeach
    </dl>

    @if ($cita->puedeCancelarse())
        <form method="POST" action="{{ route('citas.cancelar', $cita->codigo) }}" class="mt-8">
            @csrf
            @method('PATCH')
            <button class="boton-borde text-red-700">Cancelar cita</button>
        </form>
    @endif
</x-layout>
