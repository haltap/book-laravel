<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        if (! Auth::attempt($credenciales, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Credenciales incorrectas.',
            ]);
        }

        // Nuevo id de sesión al entrar: evita la fijación de sesión.
        $request->session()->regenerate();

        return redirect()->intended(route('inicio'));
    }

    /** POST /logout */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        // Invalida la sesión y genera un nuevo token CSRF.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
