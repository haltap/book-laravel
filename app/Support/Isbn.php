<?php

namespace App\Support;

use App\Models\Libro;

/**
 * ISBN internos para ediciones que no traen uno (p. ej. una edición digital propia).
 * Son ISBN-13 con dígito verificador correcto y el prefijo 979-0, que la librería usa solo
 * para sus códigos internos; así no chocan con los ISBN reales de las editoriales.
 */
class Isbn
{
    public const PREFIJO_INTERNO = '9790';

    /** Dígito verificador de un ISBN-13 a partir de sus 12 primeros dígitos. */
    public static function digitoVerificador(string $doce): int
    {
        $suma = 0;
        foreach (str_split($doce) as $i => $digito) {
            $suma += (int) $digito * ($i % 2 === 0 ? 1 : 3);
        }

        return (10 - $suma % 10) % 10;
    }

    public static function esValido13(string $isbn): bool
    {
        return preg_match('/^\d{13}$/', $isbn) === 1 && self::digitoVerificador(substr($isbn, 0, 12)) === (int) $isbn[12];
    }

    /** Siguiente ISBN interno libre: 979-0 + correlativo de 8 dígitos + verificador. */
    public static function siguienteInterno(): string
    {
        $ultimo = Libro::withTrashed()->where('isbn', 'like', self::PREFIJO_INTERNO.'%')->whereRaw('length(isbn) = 13')
            ->orderByDesc('isbn')->value('isbn');
        $numero = $ultimo ? (int) substr($ultimo, 4, 8) + 1 : 1;

        do {
            $doce = self::PREFIJO_INTERNO.str_pad((string) $numero, 8, '0', STR_PAD_LEFT);
            $isbn = $doce.self::digitoVerificador($doce);
            $numero++;
        } while (Libro::withTrashed()->where('isbn', $isbn)->exists());

        return $isbn;
    }
}
