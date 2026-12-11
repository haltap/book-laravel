<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Libro;
use App\Services\MiniaturaPortada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Imagen de portada de un libro. Sin enlace simbólico: se sirve desde el disco local,
 * igual con Apache (XAMPP) que con php artisan serve.
 * Con ?m=1 se entrega la miniatura ligera; sin ella, la imagen original.
 */
class PortadaController extends Controller
{
    public function __invoke(Request $request, MiniaturaPortada $miniaturas, int $libro): BinaryFileResponse
    {
        $ruta = Libro::withTrashed()->findOrFail($libro)->rutaPortada;
        abort_unless($ruta !== null && Storage::disk('local')->exists($ruta), 404);

        if ($request->boolean('m')) {
            $ruta = $miniaturas->de($ruta) ?? $ruta;
        }

        return response()->file(Storage::disk('local')->path($ruta), ['Cache-Control' => 'public, max-age=86400']);
    }
}
