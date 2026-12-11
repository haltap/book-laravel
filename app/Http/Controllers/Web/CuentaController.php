<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tienda\RegistroRequest;
use App\Models\User;
use App\Services\AccionPendiente;
use App\Services\CarritoService;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Registro de clientes, confirmación del correo y foto de perfil. */
class CuentaController extends Controller
{
    public function create(): View
    {
        return view('cuenta.registro');
    }

    public function store(RegistroRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        $datos['foto'] = $request->file('foto')->store('fotos', 'local');
        $usuario = User::create($datos); // rol CLIENTE por defecto

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('verification.notice')->with(...$this->enviarConfirmacion($usuario->refresh()));
    }

    public function aviso(Request $request): View|RedirectResponse
    {
        return $request->user()->hasVerifiedEmail()
            ? redirect()->route('tienda.index')
            : view('cuenta.confirmar');
    }

    /** El enlace firmado del correo; solo sirve para la cuenta con sesión iniciada. */
    public function confirmar(EmailVerificationRequest $request, CarritoService $carrito): RedirectResponse
    {
        $request->fulfill();
        if (! $request->user()->esAdmin()) {
            $carrito->fichaCliente($request->user());
        }

        if ($pendiente = app(AccionPendiente::class)->completar($request->user())) {
            return $pendiente;
        }

        return redirect()->intended(route('tienda.index'))->with('status', 'Correo confirmado. Ya puede comprar.');
    }

    public function reenviar(Request $request): RedirectResponse
    {
        return back()->with(...$this->enviarConfirmacion($request->user()));
    }

    /** Foto del propio usuario, desde el disco privado. */
    public function foto(Request $request): StreamedResponse
    {
        $ruta = $request->user()->foto;
        abort_unless($ruta !== null && Storage::disk('local')->exists($ruta), 404);

        return Storage::disk('local')->response($ruta, headers: ['Cache-Control' => 'private, max-age=300']);
    }

    /** @return array{0: string, 1: string} clave y mensaje para la sesión */
    private function enviarConfirmacion(User $usuario): array
    {
        try {
            $usuario->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            Log::warning('No se pudo enviar la confirmación de cuenta.', ['usuario' => $usuario->id, 'error' => $e->getMessage()]);

            return ['status', 'No pudimos enviar el correo. Use «Reenviar correo» en unos minutos.'];
        }

        return ['status', "Le enviamos un correo de confirmación a {$usuario->email}."];
    }
}
