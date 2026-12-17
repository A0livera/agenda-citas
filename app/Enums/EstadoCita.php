<?php

namespace App\Enums;

enum EstadoCita: string
{
    case Pendiente = 'pendiente';
    case Confirmada = 'confirmada';
    case Cancelada = 'cancelada';

    public function etiqueta(): string
    {
        return ucfirst($this->value);
    }

    /**
     * Una cita cancelada no se reactiva: su horario pudo ocuparlo otra persona.
     */
    public function puedeCambiarA(self $nuevo): bool
    {
        return match ($this) {
            self::Pendiente => in_array($nuevo, [self::Confirmada, self::Cancelada], true),
            self::Confirmada => $nuevo === self::Cancelada,
            self::Cancelada => false,
        };
    }
}
