<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Support\Isbn;
use Illuminate\Http\JsonResponse;

/** Propone el siguiente ISBN interno libre (botón «Generar» del formulario de libros). */
class IsbnNuevoController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json(['isbn' => Isbn::siguienteInterno()]);
    }
}
