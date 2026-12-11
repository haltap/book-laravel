<?php

namespace App\Services;

use App\Models\Catalogos\ModalidadLibro;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Lo que un visitante quiso hacer antes de tener sesión (agregar al carrito o
 * guardar un libro): se recuerda y se completa al entrar o confirmar el correo.
 */
class AccionPendiente
{
    private const CLAVE = 'accion_pendiente';

    public function __construct(private CarritoService $carrito, private SeguimientoService $seguimientos) {}

    public static function recordar(Request $request): void
    {
        if ($request->routeIs('carrito.agregar', 'estanteria.guardar')) {
            $request->session()->put(self::CLAVE, $request->only(['libroId', 'modalidad', 'tipo']));
        }
    }

    /** Completa la acción de un cliente confirmado; null si no había ninguna. */
    public function completar(User $usuario): ?RedirectResponse
    {
        $datos = session()->pull(self::CLAVE);
        if ($datos === null || $usuario->esAdmin() || ! $usuario->hasVerifiedEmail()) {
            if ($datos !== null && ! $usuario->esAdmin()) {
                session()->put(self::CLAVE, $datos); // espera a que confirme el correo
            }

            return null;
        }

        $valido = Validator::make($datos, [
            'libroId' => ['required', 'integer', Rule::exists('libros', 'libroId')->whereNull('fechaEliminacion')],
            'modalidad' => ['nullable', Rule::in([ModalidadLibro::FISICA, ModalidadLibro::DIGITAL])],
            'tipo' => ['nullable', Rule::in([TipoSeguimiento::FAVORITO, TipoSeguimiento::EN_ESPERA])],
        ])->passes();
        if (! $valido || empty($datos['modalidad']) === empty($datos['tipo'])) {
            return null;
        }

        $destino = redirect()->route('tienda.show', (int) $datos['libroId']);
        try {
            if (! empty($datos['modalidad'])) {
                $libro = $this->carrito->agregar($usuario, (int) $datos['libroId'], $datos['modalidad'], 1);

                return $destino->with('status', "«{$libro->titulo}» se agregó al carrito.");
            }
            $this->seguimientos->crear([
                'libroId' => (int) $datos['libroId'],
                'tipo' => $datos['tipo'],
                'clienteId' => $this->carrito->fichaCliente($usuario)->clienteId,
            ]);

            return $destino->with('status', 'Guardado en su estantería.');
        } catch (ValidationException $e) {
            return $destino->withErrors($e->errors());
        }
    }
}
