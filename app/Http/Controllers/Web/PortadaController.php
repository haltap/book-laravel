<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Libro;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Imagen de portada de un libro. Sin enlace simbólico: se sirve desde el disco local. */
class PortadaController extends Controller
{
    public function __invoke(int $libro): BinaryFileResponse
    {
        $ruta = Libro::withTrashed()->findOrFail($libro)->rutaPortada;
        abort_unless($ruta !== null && Storage::disk('local')->exists($ruta), 404);

        return response()->file(Storage::disk('local')->path($ruta), ['Cache-Control' => 'public, max-age=86400']);
    }
}
