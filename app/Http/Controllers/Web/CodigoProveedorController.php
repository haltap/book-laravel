<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use Illuminate\Http\JsonResponse;

/** Propone el siguiente código de proveedor (PRV-000), sin reutilizar los de retirados. */
class CodigoProveedorController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $ultimo = Proveedor::withTrashed()->pluck('codigo')
            ->map(fn (string $c) => preg_match('/^PRV-(\d+)$/i', $c, $m) ? (int) $m[1] : 0)->max() ?? 0;

        return response()->json(['valor' => sprintf('PRV-%03d', $ultimo + 1)]);
    }
}
