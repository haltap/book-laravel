<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

/**
 * Búsqueda de texto común a todos los listados.
 *
 * El texto se normaliza (espacios y mayúsculas no importan) y se separa en palabras: cada palabra
 * debe aparecer en alguno de los campos indicados (Y entre palabras, O entre campos). Así
 * «naruto 3», «Kotoyama night» o «978-84 pecado» encuentran lo esperado aunque las palabras
 * estén en campos distintos (título, autor, categoría, ISBN…).
 */
class Busqueda
{
    /** Máximo de palabras que se consideran (evita consultas enormes). */
    public const MAX_PALABRAS = 6;

    /** Quita espacios sobrantes y caracteres de control. */
    public static function normalizar(?string $texto): string
    {
        $texto = preg_replace('/[\p{Cc}\p{Cf}]+/u', ' ', (string) $texto);

        return trim(preg_replace('/\s+/u', ' ', $texto));
    }

    /** @return list<string> */
    public static function palabras(?string $texto): array
    {
        $texto = self::normalizar($texto);

        return $texto === '' ? [] : array_slice(explode(' ', $texto), 0, self::MAX_PALABRAS);
    }

    /**
     * @param  list<string>  $columnas  columnas del propio modelo
     * @param  array<string, list<string>>  $relaciones  relación => columnas (p. ej. 'autores' => ['nombreCompleto'])
     */
    public static function aplicar(Builder $consulta, ?string $texto, array $columnas, array $relaciones = []): Builder
    {
        foreach (self::palabras($texto) as $palabra) {
            // «978-84-…» también debe encontrar ISBN guardados sin guiones.
            $variantes = array_values(array_unique([$palabra, str_replace('-', '', $palabra)]));
            $consulta->where(function (Builder $q) use ($variantes, $columnas, $relaciones) {
                foreach ($variantes as $variante) {
                    foreach ($columnas as $columna) {
                        $q->orWhere($columna, 'like', "%{$variante}%");
                    }
                    foreach ($relaciones as $relacion => $campos) {
                        $q->orWhereHas($relacion, fn (Builder $r) => $r->where(function (Builder $g) use ($campos, $variante) {
                            foreach ($campos as $campo) {
                                $g->orWhere($campo, 'like', "%{$variante}%");
                            }
                        }));
                    }
                }
            });
        }

        return $consulta;
    }

    /** Ordena por el criterio elegido (o el predeterminado) sin aceptar columnas arbitrarias. */
    public static function ordenar(Builder $consulta, ?string $orden, array $criterios, string $predeterminado): Builder
    {
        [$columna, $direccion] = $criterios[$orden] ?? $criterios[$predeterminado];

        return $consulta->orderBy($columna, $direccion);
    }
}
