@use('App\Enums\EstadoCita')
<x-layout titulo="Panel">
    <h1 class="text-3xl font-bold">Próximas citas</h1>
    <x-error campo="estado" />

    <nav class="mt-6 flex flex-wrap gap-3" aria-label="Filtrar por estado">
        @foreach ([null, ...EstadoCita::cases()] as $opcion)
            <a href="{{ route('panel', array_filter(['estado' => $opcion?->value])) }}"
                @if ($opcion === $estado) aria-current="page" @endif
                class="rounded-full border border-slate-300 px-4 py-1.5 font-medium hover:border-marca aria-[current]:border-marca aria-[current]:bg-marca aria-[current]:text-white">
                {{ $opcion ? $opcion->etiqueta().'s' : 'Todas' }}
                ({{ $opcion ? $totales->get($opcion->value, 0) : $totales->sum() }})
            </a>
        @endforeach
    </nav>

    <div class="mt-8 overflow-x-auto">
        <table class="w-full min-w-3xl text-left">
            <thead class="border-b border-slate-300 text-sm text-slate-600">
                <tr>
                    @foreach (['Fecha', 'Cliente', 'Servicio', 'Estado', 'Acciones'] as $columna)
                        <th scope="col" class="py-3 pr-4 font-medium">{{ $columna }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($citas as $cita)
                    <tr>
                        <td class="py-4 pr-4 whitespace-nowrap">
                            <span class="font-medium">{{ $cita->inicio->translatedFormat('D j M') }}</span><br>
                            {{ $cita->inicio->format('H:i') }} a {{ $cita->fin->format('H:i') }}
                        </td>
                        <td class="py-4 pr-4">
                            <span class="font-medium">{{ $cita->nombre }}</span><br>
                            <span class="text-sm text-slate-600">{{ $cita->correo }} · {{ $cita->telefono }}</span>
                        </td>
                        <td class="py-4 pr-4">{{ $cita->servicio->nombre }}</td>
                        <td class="py-4 pr-4"><x-estado :estado="$cita->estado" /></td>
                        <td class="py-4">
                            <div class="flex gap-2">
                                @foreach ([[EstadoCita::Confirmada, 'Confirmar'], [EstadoCita::Cancelada, 'Cancelar']] as [$nuevo, $accion])
                                    @if ($cita->estado->puedeCambiarA($nuevo))
                                        <form method="POST" action="{{ route('panel.citas.update', $cita) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button name="estado" value="{{ $nuevo->value }}" class="boton-borde text-sm">
                                                {{ $accion }}<span class="sr-only"> la cita de {{ $cita->nombre }}</span>
                                            </button>
                                        </form>
                                    @endif
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-10 text-slate-600">No hay citas para mostrar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $citas->links() }}</div>
</x-layout>
