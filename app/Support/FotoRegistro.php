<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * El navegador no conserva un archivo elegido cuando el formulario vuelve con errores.
 * Si la foto del registro es válida, se guarda aparte (ligada a la sesión) hasta que
 * la cuenta se crea o la persona la quita.
 */
class FotoRegistro
{
    private const CLAVE = 'registro.foto';

    private const CARPETA = 'fotos-temporales';

    public static function ruta(): ?string
    {
        $ruta = session(self::CLAVE);

        return $ruta !== null && Storage::disk('local')->exists($ruta) ? $ruta : null;
    }

    public static function guardar(UploadedFile $foto): void
    {
        self::olvidar();
        self::limpiarViejas();
        session([self::CLAVE => $foto->store(self::CARPETA, 'local')]);
    }

    /** Pasa la foto guardada a las fotos definitivas y devuelve su nueva ruta. */
    public static function confirmar(): string
    {
        $origen = self::ruta();
        $destino = 'fotos/'.basename($origen);
        Storage::disk('local')->move($origen, $destino);
        session()->forget(self::CLAVE);

        return $destino;
    }

    public static function olvidar(): void
    {
        if ($ruta = session()->pull(self::CLAVE)) {
            Storage::disk('local')->delete($ruta);
        }
    }

    /** Las de registros abandonados hace más de un día. */
    private static function limpiarViejas(): void
    {
        $disco = Storage::disk('local');
        foreach ($disco->files(self::CARPETA) as $archivo) {
            if ($disco->lastModified($archivo) < now()->subDay()->getTimestamp()) {
                $disco->delete($archivo);
            }
        }
    }
}
