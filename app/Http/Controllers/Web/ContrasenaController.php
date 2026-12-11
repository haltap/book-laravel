<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as ReglaContrasena;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** «¿Olvidó su contraseña?»: enlace por correo y cambio con ese enlace. */
class ContrasenaController extends Controller
{
    public function solicitar(): View
    {
        return view('cuenta.olvido');
    }

    public function enviar(Request $request): RedirectResponse
    {
        $datos = $request->validate(['email' => ['required', 'email', 'max:150']], attributes: ['email' => 'correo electrónico']);

        try {
            Password::sendResetLink($datos);
        } catch (\Throwable $e) {
            Log::warning('No se pudo enviar el enlace de contraseña.', ['error' => $e->getMessage()]);
        }

        // Siempre la misma respuesta: no revela qué correos tienen cuenta.
        return back()->with('status', 'Si ese correo tiene una cuenta, le enviamos un enlace para cambiar la contraseña.');
    }

    public function formulario(Request $request, string $token): View
    {
        return view('cuenta.restablecer', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function restablecer(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'max:72', ReglaContrasena::min(8)->letters()->numbers()],
        ], attributes: ['email' => 'correo electrónico', 'password' => 'contraseña']);

        $estado = Password::reset($datos, function (User $usuario, string $contrasena) {
            $usuario->forceFill(['password' => $contrasena, 'remember_token' => Str::random(60)])->save();
            $usuario->tokens()->delete(); // los tokens de API anteriores dejan de servir
        });

        if ($estado !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages(['email' => 'El enlace no es válido o ya venció. Solicite uno nuevo.']);
        }

        return redirect()->route('login')->with('status', 'Contraseña cambiada. Ya puede iniciar sesión.');
    }
}
