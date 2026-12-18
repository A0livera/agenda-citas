<?php

namespace App\Services;

use App\Enums\EstadoCita;
use App\Mail\AvisoCita;
use App\Models\Cita;
use App\Models\Servicio;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

/**
 * Reglas de la agenda: qué horarios están libres y cómo se reserva uno.
 *
 * La lista que ve el cliente y la reserva usan el mismo cálculo, de modo que
 * no pueden contradecirse.
 */
class Agenda
{
    /**
     * Horas de inicio libres para un servicio en una fecha.
     *
     * @return Collection<int, CarbonImmutable>
     */
    public function horariosLibres(Servicio $servicio, CarbonImmutable $fecha): Collection
    {
        $fecha = $fecha->startOfDay();

        if ($fecha->isAfter($this->ultimaFecha())) {
            return collect();
        }

        $desde = now()->addHours(config('agenda.horas_minimas'));
        $ocupadas = Cita::vigentes()
            ->where('inicio', '<', $fecha->addDay())
            ->where('fin', '>', $fecha)
            ->get(['inicio', 'fin']);

        $libres = collect();

        foreach (config('agenda.horario')[$fecha->dayOfWeek] as [$apertura, $cierre]) {
            $inicio = $fecha->setTimeFromTimeString($apertura);
            $cierre = $fecha->setTimeFromTimeString($cierre);

            while (($fin = $inicio->addMinutes($servicio->duracion_minutos))->lte($cierre)) {
                // Dos citas se cruzan si cada una empieza antes de que termine la otra.
                $seCruza = $ocupadas->contains(
                    fn (Cita $cita) => $cita->inicio->lt($fin) && $cita->fin->gt($inicio)
                );

                if (! $seCruza && $inicio->gte($desde)) {
                    $libres->push($inicio);
                }

                $inicio = $inicio->addMinutes(config('agenda.intervalo_minutos'));
            }
        }

        return $libres;
    }

    /**
     * Reserva un horario. El candado evita que dos personas que envían el
     * formulario a la vez se queden con el mismo.
     *
     * @param  array{nombre: string, correo: string, telefono: string}  $cliente
     *
     * @throws HorarioNoDisponible
     */
    public function reservar(Servicio $servicio, CarbonImmutable $inicio, array $cliente): Cita
    {
        $cita = Cache::lock('agenda:reservar', 10)->block(5, function () use ($servicio, $inicio, $cliente) {
            $libre = $this->horariosLibres($servicio, $inicio)
                ->contains(fn (CarbonImmutable $hora) => $hora->equalTo($inicio));

            if (! $libre) {
                throw new HorarioNoDisponible;
            }

            return $servicio->citas()->create([
                ...$cliente,
                'inicio' => $inicio,
                'fin' => $inicio->addMinutes($servicio->duracion_minutos),
            ]);
        });

        $this->avisar($cita);

        return $cita;
    }

    /**
     * Cambia el estado y avisa a la persona. Devuelve false si el cambio no
     * está permitido.
     */
    public function cambiarEstado(Cita $cita, EstadoCita $nuevo): bool
    {
        if (! $cita->estado->puedeCambiarA($nuevo)) {
            return false;
        }

        $cita->update(['estado' => $nuevo]);
        $this->avisar($cita);

        return true;
    }

    private function avisar(Cita $cita): void
    {
        Mail::to($cita->correo)->queue(new AvisoCita($cita, $cita->estado));
    }

    /** Minutos del tramo de atención más largo de la semana. */
    public function duracionMaxima(): int
    {
        return (int) collect(config('agenda.horario'))
            ->flatten(1)
            ->max(fn (array $tramo) => CarbonImmutable::parse($tramo[0])->diffInMinutes(CarbonImmutable::parse($tramo[1])));
    }

    public function ultimaFecha(): CarbonImmutable
    {
        return CarbonImmutable::today()->addDays(config('agenda.dias_maximos'));
    }
}
