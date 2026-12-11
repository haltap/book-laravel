<?php

namespace App\Mail;

use App\Models\SeguimientoLibro;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Aviso al cliente en lista de espera: el libro físico volvió a estar disponible. */
class LibroDisponibleMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public SeguimientoLibro $seguimiento) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "«{$this->seguimiento->libro->titulo}» ya está disponible");
    }

    public function content(): Content
    {
        return new Content(view: 'correos.libro-disponible');
    }
}
