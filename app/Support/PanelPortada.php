<?php

namespace App\Support;

use App\Models\Libro;
use App\Services\MiniaturaPortada;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Portada diminuta y en blanco y negro para los paneles de la bienvenida, incrustada en la
 * propia página (data URI): aparece a la vez que la animación, sin pedir nada más al servidor.
 */
class PanelPortada
{
    private const ANCHO = 160;

    public static function de(Libro $libro): ?string
    {
        $ruta = $libro->rutaPortada;
        $disco = Storage::disk('local');
        if (! $ruta || ! $disco->exists($ruta) || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $clave = 'panel-portada-160:'.md5($ruta.'|'.$disco->lastModified($ruta).'|'.$disco->size($ruta));

        return Cache::rememberForever($clave, function () use ($ruta, $disco) {
            $origen = @imagecreatefromstring((string) $disco->get(app(MiniaturaPortada::class)->de($ruta) ?? $ruta));
            if ($origen === false) {
                return null;
            }

            $alto = (int) round(imagesy($origen) * self::ANCHO / imagesx($origen));
            $lienzo = imagecreatetruecolor(self::ANCHO, $alto);
            imagefill($lienzo, 0, 0, imagecolorallocate($lienzo, 255, 255, 255));
            imagecopyresampled($lienzo, $origen, 0, 0, 0, 0, self::ANCHO, $alto, imagesx($origen), imagesy($origen));
            imagefilter($lienzo, IMG_FILTER_GRAYSCALE); // la bienvenida las muestra así

            ob_start();
            imagejpeg($lienzo, null, 55);

            return 'data:image/jpeg;base64,'.base64_encode((string) ob_get_clean());
        });
    }
}
