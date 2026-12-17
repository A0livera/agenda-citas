<?php

namespace App\Mail;

use App\Enums\EstadoCita;
use App\Models\Cita;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Avisa a la persona del estado de su cita. Se envía en segundo plano para
 * que un servidor de correo lento no retrase la página.
 *
 * El estado se recibe aparte porque la cita se vuelve a leer al enviar el
 * correo y, para entonces, pudo haber cambiado otra vez.
 */
class AvisoCita extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Cita $cita, public EstadoCita $estado) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->titulo());
    }

    public function content(): Content
    {
        return new Content(markdown: 'correos.aviso-cita', with: [
            'titulo' => $this->titulo(),
            'mensaje' => match ($this->estado) {
                EstadoCita::Pendiente => 'Te avisaremos por correo cuando la confirmemos.',
                EstadoCita::Confirmada => 'Te esperamos en la fecha y hora indicadas.',
                EstadoCita::Cancelada => 'El horario quedó libre. Puedes reservar otro cuando quieras.',
            },
        ]);
    }

    private function titulo(): string
    {
        return match ($this->estado) {
            EstadoCita::Pendiente => 'Recibimos tu solicitud de cita',
            EstadoCita::Confirmada => 'Tu cita está confirmada',
            EstadoCita::Cancelada => 'Tu cita fue cancelada',
        };
    }
}
