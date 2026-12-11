<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RestablecerContrasenaMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $usuario, public string $enlace) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Restablezca su contraseña de '.config('app.name'));
    }

    public function content(): Content
    {
        return new Content(view: 'correos.restablecer-contrasena', text: 'correos.texto.restablecer-contrasena');
    }
}
