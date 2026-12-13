<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Factura;
use App\Models\LicenciaLectura;
use App\Models\OrdenVenta;
use App\Models\SeguimientoLibro;
use App\Rules\ContrasenaSegura;
use App\Services\CarritoService;
use App\Services\ComprasDigitales;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** «Mi cuenta» del cliente. El correo (su usuario) no se cambia aquí. */
class PerfilController extends Controller
{
    public function __construct(private CarritoService $cuentas, private ComprasDigitales $digitales) {}

    public function edit(Request $request): View
    {
        $cliente = $this->cuentas->fichaCliente($request->user());
        $clienteId = $cliente->clienteId;
        $propias = $this->digitales->propias($clienteId);

        return view('cuenta.perfil', [
            'usuario' => $request->user(),
            'cliente' => $cliente,
            'totales' => [
                'libros' => $propias->count(),
                'pedidos' => OrdenVenta::where('clienteId', $clienteId)->count(),
                'facturas' => Factura::whereHas('orden', fn ($q) => $q->where('clienteId', $clienteId))->count(),
                'guardados' => SeguimientoLibro::where('clienteId', $clienteId)->whereHas('libro')->count(),
            ],
            // La lectura empezada más reciente, para retomarla desde aquí.
            'enLectura' => LicenciaLectura::with('libro')
                ->whereIn('licenciaLecturaId', $propias->values())
                ->where('porcentajeAvance', '>', 0)->where('porcentajeAvance', '<', 100)
                ->orderByDesc('fechaUltimoAcceso')->first(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+()\s-]{8,20}$/'],
            'direccionEnvio' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], attributes: ['name' => 'nombre completo', 'telefono' => 'teléfono', 'direccionEnvio' => 'dirección de envío', 'foto' => 'imagen']);

        $usuario = $request->user();
        $anterior = $usuario->foto;
        DB::transaction(function () use ($request, $usuario, $datos) {
            $usuario->name = $datos['name'];
            if ($request->hasFile('foto')) {
                $usuario->foto = $request->file('foto')->store('fotos', 'local');
            }
            $usuario->save();
            $this->cuentas->fichaCliente($usuario)->fill([
                'nombreCompleto' => $datos['name'],
                'telefono' => $datos['telefono'] ?? null,
                'direccionEnvio' => $datos['direccionEnvio'] ?? null,
            ])->save();
        });
        if ($anterior !== null && $anterior !== $usuario->foto) {
            Storage::disk('local')->delete($anterior);
        }

        return back()->with('status', 'Sus datos se guardaron.');
    }

    public function contrasena(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'actual' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'max:72', ContrasenaSegura::regla()],
        ], attributes: ['actual' => 'contraseña actual', 'password' => 'contraseña nueva']);

        $request->user()->forceFill(['password' => $datos['password'], 'remember_token' => Str::random(60)])->save();
        $request->session()->regenerate();

        return back()->with('status', 'Contraseña cambiada.');
    }
}
