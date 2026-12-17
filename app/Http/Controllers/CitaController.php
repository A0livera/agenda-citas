<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCita;
use App\Http\Requests\ReservarCitaRequest;
use App\Models\Cita;
use App\Models\Servicio;
use App\Services\Agenda;
use App\Services\HorarioNoDisponible;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CitaController extends Controller
{
    public function store(ReservarCitaRequest $request, Servicio $servicio, Agenda $agenda): RedirectResponse
    {
        try {
            $cita = $agenda->reservar(
                $servicio,
                CarbonImmutable::parse($request->validated('inicio')),
                $request->safe()->only(['nombre', 'correo', 'telefono']),
            );
        } catch (HorarioNoDisponible) {
            return back()->withInput()->withErrors([
                'inicio' => 'Ese horario ya no está disponible. Elige otro.',
            ]);
        }

        return redirect()->route('citas.show', $cita->codigo)
            ->with('aviso', 'Recibimos tu solicitud. Guarda este enlace para consultarla.');
    }

    public function show(Cita $cita): View
    {
        return view('citas.show', ['cita' => $cita->load('servicio')]);
    }

    public function cancelar(Cita $cita, Agenda $agenda): RedirectResponse
    {
        if (! $cita->puedeCancelarse()) {
            return back()->withErrors(['cita' => 'Esta cita ya no se puede cancelar.']);
        }

        $agenda->cambiarEstado($cita, EstadoCita::Cancelada);

        return back()->with('aviso', 'Cancelaste tu cita.');
    }
}
