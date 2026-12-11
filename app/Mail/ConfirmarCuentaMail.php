<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

/**
 * Confirmación de cuenta: usuario, foto elegida y enlace. La contraseña nunca se
 * envía por correo (se guarda solo cifrada).
 */
class ConfirmarCuentaMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $usuario, public string $enlace) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Confirme su cuenta en '.config('app.name'));
    }

    public function content(): Content
    {
        $disco = Storage::disk('local');

        return new Content(view: 'correos.confirmar-cuenta', text: 'correos.texto.confirmar-cuenta', with: [
            'rutaFoto' => $this->usuario->foto && $disco->exists($this->usuario->foto) ? $disco->path($this->usuario->foto) : null,
        ]);
    }
}
