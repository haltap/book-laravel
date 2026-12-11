<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

/**
 * Miniaturas ligeras de las portadas para listados y tarjetas. La imagen original
 * se conserva intacta para la ficha del libro.
 */
class MiniaturaPortada
{
    public const ANCHO = 260;

    public function ruta(string $original): string
    {
        return 'portadas/mini/'.pathinfo($original, PATHINFO_FILENAME).'.jpg';
    }

    /** Ruta de la miniatura; la crea si aún no existe. Null si la imagen no se puede leer. */
    public function de(string $original): ?string
    {
        $mini = $this->ruta($original);

        return Storage::disk('local')->exists($mini) ? $mini : $this->generar($original);
    }

    public function generar(string $original): ?string
    {
        $disco = Storage::disk('local');
        if (! $disco->exists($original) || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $origen = @imagecreatefromstring($disco->get($original));
        if ($origen === false) {
            return null;
        }

        [$ancho, $alto] = [imagesx($origen), imagesy($origen)];
        $nuevoAncho = min($ancho, self::ANCHO); // nunca se agranda
        $nuevoAlto = (int) round($alto * $nuevoAncho / $ancho);

        // Lienzo blanco: las imágenes PNG o WebP con transparencia no quedan negras al pasar a JPG.
        $lienzo = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
        imagefill($lienzo, 0, 0, imagecolorallocate($lienzo, 255, 255, 255));
        imagecopyresampled($lienzo, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

        ob_start();
        imagejpeg($lienzo, null, 82);
        $jpg = (string) ob_get_clean();

        $disco->put($destino = $this->ruta($original), $jpg);

        return $destino;
    }
}
