<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Foto de perfil de un cliente. Solo el personal la ve (está en el grupo de administración). */
class FotoClienteController extends Controller
{
    public function __invoke(int $cliente): BinaryFileResponse
    {
        $ruta = Cliente::withTrashed()->findOrFail($cliente)->usuario?->foto;
        abort_unless($ruta !== null && Storage::disk('local')->exists($ruta), 404);

        return response()->file(Storage::disk('local')->path($ruta), ['Cache-Control' => 'private, max-age=300']);
    }
}
