<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use App\Services\Agenda;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class ServicioController extends Controller
{
    public function index(): View
    {
        return view('inicio', [
            'servicios' => Servicio::where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function show(Request $request, Servicio $servicio, Agenda $agenda): View
    {
        abort_unless($servicio->activo, 404);

        // Una fecha inválida en la URL se ignora y se muestra la de mañana.
        $valida = Validator::make($request->query(), ['fecha' => 'required|date_format:Y-m-d'])->passes();
        $fecha = $valida ? CarbonImmutable::parse($request->query('fecha')) : CarbonImmutable::tomorrow();

        return view('servicios.show', [
            'servicio' => $servicio,
            'fecha' => $fecha,
            'ultimaFecha' => $agenda->ultimaFecha(),
            'horarios' => $agenda->horariosLibres($servicio, $fecha),
        ]);
    }
}
