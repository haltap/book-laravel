<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AccionPendiente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Inicio y cierre de sesión de las pantallas Blade (sesión + CSRF).
 */
class AuthController extends Controller
{
    /** GET /login */
    public function create(): View
    {
        return view('auth.login');
    }

    /** POST /login */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credenciales = $request->validated();

        // Cinco fallos seguidos bloquean esa cuenta desde esa dirección por dos minutos.
        $clave = Str::lower($credenciales['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($clave, 5)) {
            $segundos = RateLimiter::availableIn($clave);
            throw ValidationException::withMessages([
                'email' => "Demasiados intentos fallidos. Espere {$segundos} segundos para volver a intentarlo.",
            ]);
        }

        if (! Auth::attempt($credenciales, $request->boolean('remember'))) {
            RateLimiter::hit($clave, 120);
            throw ValidationException::withMessages([
                'email' => 'Credenciales incorrectas.',
            ]);
        }
        RateLimiter::clear($clave);

        // Nuevo id de sesión al entrar: evita la fijación de sesión.
        $request->session()->regenerate();

        if ($request->user()->esAdmin()) {
            return redirect()->intended(route('inicio'));
        }

        // Un cliente no debe volver a una pantalla del personal que visitó antes.
        $destino = (string) parse_url((string) $request->session()->get('url.intended'), PHP_URL_PATH);
        if (preg_match('#/(inicio|ordenes|facturas|reposiciones|licencias|seguimientos|libros|categorias|autores|clientes|proveedores)(/|$)#', $destino)) {
            $request->session()->forget('url.intended');
        }

        if ($pendiente = app(AccionPendiente::class)->completar($request->user())) {
            $request->session()->forget('url.intended');

            return $pendiente;
        }

        return redirect()->intended(route('tienda.index'));
    }

    /** POST /logout */
    public function destroy(Request $request): RedirectResponse
    {
        $esAdmin = (bool) $request->user()?->esAdmin();
        Auth::guard('web')->logout();

        // Invalida la sesión y genera un nuevo token CSRF.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // El cliente vuelve a la tienda; el personal, al inicio de sesión.
        return redirect()->route($esAdmin ? 'login' : 'tienda.index');
    }
}
