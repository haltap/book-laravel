<?php

namespace App\Mail;

use App\Models\SeguimientoLibro;
use App\Services\MiniaturaPortada;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

/** Aviso al cliente en lista de deseados: el libro físico volvió a estar disponible. */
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
        $ruta = $this->seguimiento->libro->rutaPortada;
        $disco = Storage::disk('local');
        $mini = $ruta ? app(MiniaturaPortada::class)->ruta($ruta) : null;
        $archivo = $mini && $disco->exists($mini) ? $mini : ($ruta && $disco->exists($ruta) ? $ruta : null);

        return new Content(
            view: 'correos.libro-disponible',
            text: 'correos.texto.libro-disponible',
            with: ['rutaPortada' => $archivo ? $disco->path($archivo) : null],
        );
    }
}
