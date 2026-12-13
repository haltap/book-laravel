<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tienda\RegistroRequest;
use App\Models\User;
use App\Services\AccionPendiente;
use App\Services\CarritoService;
use App\Support\FotoRegistro;
use Illuminate\Auth\Events\Verified;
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
        if ($request->usaFotoGuardada()) {
            $datos['foto'] = FotoRegistro::confirmar();
        } else {
            $datos['foto'] = $request->file('foto')->store('fotos', 'local');
            FotoRegistro::olvidar();
        }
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

    /**
     * El enlace firmado del correo confirma la cuenta e inicia su sesión, aunque se abra
     * sin sesión o con la de otra persona. Como llave sirve una sola vez: si la cuenta ya
     * estaba confirmada no vuelve a iniciar sesión.
     */
    public function confirmar(Request $request, int $id, string $hash, CarritoService $carrito): RedirectResponse
    {
        $usuario = User::find($id);
        abort_unless(
            $request->hasValidSignature() && $usuario && hash_equals(sha1($usuario->getEmailForVerification()), $hash),
            403,
            'El enlace de confirmación venció o no es válido. Inicie sesión y pida uno nuevo.',
        );
        $propia = Auth::id() === $usuario->getKey();

        if ($usuario->hasVerifiedEmail()) {
            return $propia
                ? redirect()->route('tienda.index')->with('status', 'Su correo ya estaba confirmado.')
                : redirect()->route('login')->with('status', 'Esa cuenta ya estaba confirmada. Inicie sesión para entrar.');
        }

        $usuario->markEmailAsVerified();
        event(new Verified($usuario));

        if (! $propia) {
            if (Auth::check()) { // no mezclar el carrito ni los datos de la otra cuenta
                Auth::logout();
                $request->session()->invalidate();
            }
            Auth::login($usuario);
            $request->session()->regenerate();
        }
        if (! $usuario->esAdmin()) {
            $carrito->fichaCliente($usuario);
        }

        $mensaje = "¡Listo, {$usuario->name}! Su correo quedó confirmado y ya inició sesión.";
        if ($pendiente = app(AccionPendiente::class)->completar($usuario)) {
            return $pendiente->with('status', trim($mensaje.' '.session('status')));
        }

        return redirect()->route('tienda.index')->with('status', $mensaje);
    }

    /** Vista previa de la foto que se conservó tras un error en el registro. */
    public function fotoRegistro(): StreamedResponse
    {
        abort_unless($ruta = FotoRegistro::ruta(), 404);

        return Storage::disk('local')->response($ruta, headers: ['Cache-Control' => 'no-store']);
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
