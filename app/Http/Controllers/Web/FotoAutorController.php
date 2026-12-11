<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Autor;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Retrato de un autor. Solo el personal lo ve (está en el grupo de administración). */
class FotoAutorController extends Controller
{
    public function __invoke(int $autor): BinaryFileResponse
    {
        $ruta = Autor::withTrashed()->findOrFail($autor)->rutaFoto;
        abort_unless($ruta !== null && Storage::disk('local')->exists($ruta), 404);

        return response()->file(Storage::disk('local')->path($ruta), ['Cache-Control' => 'private, max-age=3600']);
    }
}
