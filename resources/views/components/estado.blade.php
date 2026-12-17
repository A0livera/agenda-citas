@props(['estado'])
<span @class([
    'inline-block rounded-full px-3 py-0.5 text-sm font-medium',
    'bg-amber-100 text-amber-900' => $estado === App\Enums\EstadoCita::Pendiente,
    'bg-emerald-100 text-emerald-900' => $estado === App\Enums\EstadoCita::Confirmada,
    'bg-slate-200 text-slate-800' => $estado === App\Enums\EstadoCita::Cancelada,
])>{{ $estado->etiqueta() }}</span>
