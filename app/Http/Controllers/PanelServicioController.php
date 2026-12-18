<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarServicioRequest;
use App\Models\Servicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PanelServicioController extends Controller
{
    public function index(): View
    {
        return view('panel.servicios.index', [
            'servicios' => Servicio::orderByDesc('activo')->orderBy('nombre')->get(),
        ]);
    }

    public function create(): View
    {
        return view('panel.servicios.formulario', ['servicio' => new Servicio]);
    }

    public function store(GuardarServicioRequest $request): RedirectResponse
    {
        $servicio = Servicio::create($request->validated());

        return redirect()->route('panel.servicios.index')->with('aviso', "Se creó el servicio {$servicio->nombre}.");
    }

    public function edit(Servicio $servicio): View
    {
        return view('panel.servicios.formulario', ['servicio' => $servicio]);
    }

    public function update(GuardarServicioRequest $request, Servicio $servicio): RedirectResponse
    {
        // Las citas guardan su propia hora de fin, así que cambiar la duración
        // solo afecta a las reservas nuevas.
        $servicio->update($request->validated());

        return redirect()->route('panel.servicios.index')->with('aviso', "Se guardó el servicio {$servicio->nombre}.");
    }

    /** Los servicios se desactivan en vez de borrarse para conservar sus citas. */
    public function cambiarActivo(Request $request, Servicio $servicio): RedirectResponse
    {
        $request->validate(['activo' => ['required', 'boolean']]);
        $servicio->update(['activo' => $request->boolean('activo')]);

        return back()->with('aviso', $servicio->activo
            ? "{$servicio->nombre} ya se puede reservar."
            : "{$servicio->nombre} dejó de ofrecerse. Sus citas se conservan.");
    }
}
