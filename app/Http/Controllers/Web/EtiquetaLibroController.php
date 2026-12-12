<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Etiqueta;
use App\Models\Libro;
use Illuminate\Http\RedirectResponse;

/** Quita una etiqueta de un libro (paso previo para poder eliminar la etiqueta). */
class EtiquetaLibroController extends Controller
{
    public function destroy(int $etiqueta, int $libro): RedirectResponse
    {
        $etiqueta = Etiqueta::findOrFail($etiqueta);
        $libro = Libro::findOrFail($libro);
        $libro->etiquetas()->detach($etiqueta->etiquetaId);
        $libro->touch(); // deja constancia del cambio en la auditoría del libro

        return redirect()->route('etiquetas.show', $etiqueta->etiquetaId)
            ->with('status', "Se quitó «{$etiqueta->nombre}» de «{$libro->titulo}».");
    }
}
