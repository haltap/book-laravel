<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * El navegador no vuelve a rellenar un selector de archivo. Cuando un formulario falla la
 * validación, lo elegido se guarda aparte y se usa en el siguiente intento. El formulario solo
 * lleva una clave; la ruta queda en la sesión de quien lo subió.
 */
class ArchivosPendientes
{
    private const CARPETA = 'pendientes';

    /** @param Collection<int, array<string, mixed>> $campos campos de archivo del formulario */
    public static function recuperar(Request $request, Collection $campos): void
    {
        foreach ($campos as $campo) {
            $nombre = $campo['nombre'];
            $quitado = isset($campo['quitar']) && $request->boolean($campo['quitar']);
            $dato = session('pendientes.'.(string) $request->input("{$nombre}Pendiente"));
            if ($quitado || $request->files->has($nombre) || ! self::vigente($dato, $nombre)) {
                continue;
            }
            $request->files->set($nombre, new UploadedFile(Storage::disk('local')->path($dato['ruta']), $dato['nombre'], $dato['mime'], null, true));
            // La petición puede tener ya convertida su lista de archivos: se vuelve a leer.
            (function () {
                $this->convertedFiles = null;
            })->call($request);
        }
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $campos
     * @param  array<int, string>  $conError  un archivo rechazado no se conserva
     */
    public static function conservar(Request $request, Collection $campos, array $conError): void
    {
        self::limpiarViejos();
        foreach ($campos as $campo) {
            $nombre = $campo['nombre'];
            $archivo = $request->file($nombre);
            if (! $archivo instanceof UploadedFile || ! $archivo->isValid() || in_array($nombre, $conError, true)) {
                continue;
            }
            $clave = (string) $request->input("{$nombre}Pendiente");
            $anterior = session("pendientes.{$clave}");
            // El recuperado del intento anterior ya está guardado: se mantiene con la misma clave.
            if (! self::vigente($anterior, $nombre) || $archivo->getRealPath() !== realpath(Storage::disk('local')->path($anterior['ruta']))) {
                $clave = Str::random(40);
                session(["pendientes.{$clave}" => [
                    'campo' => $nombre,
                    'ruta' => $archivo->storeAs(self::CARPETA, $clave, 'local'),
                    'nombre' => $archivo->getClientOriginalName(),
                    'mime' => (string) $archivo->getMimeType(),
                ]]);
            }
            $request->merge(["{$nombre}Pendiente" => $clave]); // viaja con los datos anteriores del formulario
        }
    }

    /** @param Collection<int, array<string, mixed>> $campos */
    public static function descartar(Request $request, Collection $campos): void
    {
        foreach ($campos as $campo) {
            $clave = (string) $request->input("{$campo['nombre']}Pendiente");
            $dato = session("pendientes.{$clave}");
            if (self::vigente($dato, $campo['nombre'])) {
                Storage::disk('local')->delete($dato['ruta']);
                session()->forget("pendientes.{$clave}");
            }
        }
    }

    /** @return array{clave: string, campo: string, ruta: string, nombre: string, mime: string}|null el que espera en el formulario */
    public static function de(string $campo): ?array
    {
        $clave = (string) old("{$campo}Pendiente");
        $dato = session("pendientes.{$clave}");

        return $clave !== '' && self::vigente($dato, $campo) ? ['clave' => $clave, ...$dato] : null;
    }

    /** @param array{ruta: string, mime: string} $pendiente imagen incrustada, para no publicar una dirección temporal */
    public static function vistaPrevia(array $pendiente): string
    {
        return "data:{$pendiente['mime']};base64,".base64_encode((string) Storage::disk('local')->get($pendiente['ruta']));
    }

    private static function vigente(mixed $dato, string $campo): bool
    {
        return is_array($dato) && ($dato['campo'] ?? null) === $campo && Storage::disk('local')->exists($dato['ruta']);
    }

    /** Los formularios abandonados no deben acumular archivos. */
    private static function limpiarViejos(): void
    {
        $disco = Storage::disk('local');
        foreach ($disco->files(self::CARPETA) as $ruta) {
            if ($disco->lastModified($ruta) < now()->subDay()->getTimestamp()) {
                $disco->delete($ruta);
            }
        }
    }
}
