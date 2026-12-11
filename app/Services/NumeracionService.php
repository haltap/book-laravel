<?php

namespace App\Services;

use App\Models\SecuenciaDocumento;
use Illuminate\Support\Facades\DB;

/**
 * Genera números correlativos de documentos (CLI-000001, ORD-00000001,
 * 000-001-01-00000001...).
 *
 * lockForUpdate bloquea la fila de la secuencia hasta que termine la transacción:
 * dos usuarios que facturen al mismo tiempo nunca reciben el mismo número.
 * Debe llamarse dentro de la misma transacción que guarda el documento, así un
 * error no consume el número.
 */
class NumeracionService
{
    public function siguiente(string $codigoSecuencia): string
    {
        if (DB::transactionLevel() === 0) {
            throw new \LogicException('La numeración debe generarse dentro de una transacción.');
        }

        $secuencia = SecuenciaDocumento::where('codigo', $codigoSecuencia)->lockForUpdate()->firstOrFail();
        $numero = $secuencia->siguienteNumero;

        $secuencia->siguienteNumero = $numero + 1;
        $secuencia->save();

        return $secuencia->prefijo.str_pad((string) $numero, $secuencia->longitudNumero, '0', STR_PAD_LEFT);
    }
}
