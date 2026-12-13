<?php

namespace App\Support;

use App\Models\Libro;
use App\Services\MiniaturaPortada;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Color dominante real de la portada de un libro, para tintar el fondo que la enmarca.
 *
 * Se muestrea la miniatura con GD y se guarda en caché (la clave cambia si cambia el archivo).
 * Devuelve «R G B» (listo para rgb(... / alfa) en CSS) o null si no hay imagen que leer.
 */
class ColorPortada
{
    public static function de(Libro $libro): ?string
    {
        $ruta = $libro->rutaPortada;
        $disco = Storage::disk('local');
        if (! $ruta || ! $disco->exists($ruta) || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $clave = 'color-portada:'.md5($ruta.'|'.$disco->lastModified($ruta).'|'.$disco->size($ruta));

        return Cache::rememberForever($clave, function () use ($ruta, $disco) {
            $miniatura = app(MiniaturaPortada::class)->de($ruta) ?? $ruta;

            return self::muestrear((string) $disco->get($miniatura));
        });
    }

    /** Color con más presencia, dando peso a los tonos vivos para que no gane el blanco del fondo. */
    public static function muestrear(string $contenido): ?string
    {
        $origen = @imagecreatefromstring($contenido);
        if ($origen === false) {
            return null;
        }

        [$ancho, $alto] = [24, 36];
        $lienzo = imagecreatetruecolor($ancho, $alto);
        imagecopyresampled($lienzo, $origen, 0, 0, 0, 0, $ancho, $alto, imagesx($origen), imagesy($origen));

        $grupos = [];
        for ($x = 0; $x < $ancho; $x++) {
            for ($y = 0; $y < $alto; $y++) {
                $color = imagecolorat($lienzo, $x, $y);
                [$r, $g, $b] = [($color >> 16) & 255, ($color >> 8) & 255, $color & 255];
                $max = max($r, $g, $b);
                $saturacion = $max === 0 ? 0 : ($max - min($r, $g, $b)) / $max;
                // Casi blanco o casi negro cuentan muy poco: suelen ser márgenes y texto.
                $peso = ($max < 40 || min($r, $g, $b) > 225) ? 0.05 : 0.2 + $saturacion * $saturacion * 3;

                $indice = (($r >> 5) << 6) | (($g >> 5) << 3) | ($b >> 5);
                $grupos[$indice] ??= [0.0, 0.0, 0.0, 0.0];
                $grupos[$indice][0] += $peso;
                $grupos[$indice][1] += $r * $peso;
                $grupos[$indice][2] += $g * $peso;
                $grupos[$indice][3] += $b * $peso;
            }
        }

        usort($grupos, fn (array $a, array $b) => $b[0] <=> $a[0]);
        [$peso, $r, $g, $b] = $grupos[0];

        return sprintf('%d %d %d', round($r / $peso), round($g / $peso), round($b / $peso));
    }
}
