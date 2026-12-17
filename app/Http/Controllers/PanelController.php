<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCita;
use App\Models\Cita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PanelController extends Controller
{
    public function index(Request $request): View
    {
        $estado = EstadoCita::tryFrom((string) $request->string('estado'));

        $proximas = Cita::where('inicio', '>=', today());

        return view('panel.index', [
            'estado' => $estado,
            'totales' => (clone $proximas)->toBase()
                ->selectRaw('estado, count(*) as total')
                ->groupBy('estado')
                ->pluck('total', 'estado'),
            'citas' => $proximas->with('servicio')
                ->when($estado, fn ($consulta) => $consulta->where('estado', $estado))
                ->orderBy('inicio')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function update(Request $request, Cita $cita): RedirectResponse
    {
        $datos = $request->validate(['estado' => ['required', Rule::enum(EstadoCita::class)]]);
        $nuevo = EstadoCita::from($datos['estado']);

        if (! $cita->estado->puedeCambiarA($nuevo)) {
            return back()->withErrors(['estado' => 'Ese cambio de estado no está permitido.']);
        }

        $cita->update(['estado' => $nuevo]);

        return back()->with('aviso', "La cita de {$cita->nombre} quedó {$nuevo->value}.");
    }
}
