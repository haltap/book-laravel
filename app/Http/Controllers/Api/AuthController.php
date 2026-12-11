<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Autenticación de la API con tokens personales de Sanctum (Bearer).
 */
class AuthController extends Controller
{
    /** Duración del token personal, en horas. */
    private const HORAS_TOKEN = 2;

    /**
     * POST /api/login (público, 6 intentos por minuto).
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $datos = $request->validated();
        $usuario = User::where('email', $datos['email'])->first();

        // Mismo mensaje si el correo no existe o la contraseña falla:
        // así no se revela qué cuentas existen.
        if (! $usuario || ! Hash::check($datos['password'], $usuario->password)) {
            return response()->json(['message' => 'Credenciales incorrectas.'], 401);
        }

        if (! $usuario->esAdmin()) {
            return response()->json(['message' => 'Esta cuenta no tiene acceso a la API de administración.'], 403);
        }

        $expira = now()->addHours(self::HORAS_TOKEN);
        $token = $usuario->createToken('api', ['*'], $expira);

        return response()->json([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $expira->toIso8601String(),
            'user' => $this->datosUsuario($usuario),
        ]);
    }

    /**
     * GET /api/me (requiere token).
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json(['user' => $this->datosUsuario($request->user())]);
    }

    /**
     * POST /api/logout (requiere token). Revoca solo el token usado en esta petición.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada.']);
    }

    /**
     * Campos públicos del usuario (nunca contraseña ni tokens).
     *
     * @return array<string, mixed>
     */
    private function datosUsuario(User $usuario): array
    {
        return [
            'id' => $usuario->id,
            'name' => $usuario->name,
            'email' => $usuario->email,
        ];
    }
}
