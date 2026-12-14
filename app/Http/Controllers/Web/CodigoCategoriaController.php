<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Propone un código de categoría libre: CAT- y las tres primeras letras del nombre
 * (CAT-CIE, CAT-CIE2…). Sin nombre todavía, un número: CAT-001.
 */
class CodigoCategoriaController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $usados = Categoria::withTrashed()->pluck('codigo')->map(fn (string $c) => Str::upper($c))->flip();
        $letras = substr(preg_replace('/[^A-Z]/', '', Str::upper(Str::ascii($request->string('nombre')->toString()))), 0, 3);

        if ($letras !== '') {
            $codigo = 'CAT-'.$letras;
            for ($n = 2; $usados->has($codigo); $n++) {
                $codigo = 'CAT-'.$letras.$n;
            }
        } else {
            for ($n = 1; $usados->has($codigo = sprintf('CAT-%03d', $n)); $n++);
        }

        return response()->json(['valor' => $codigo]);
    }
}
