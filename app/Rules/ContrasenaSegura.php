<?php

namespace App\Rules;

use Illuminate\Validation\Rules\Password;

/** Regla única de contraseñas para registro, cambio y restablecimiento. */
class ContrasenaSegura
{
    public const AYUDA = 'Mínimo 10 caracteres, con mayúsculas, minúsculas y números.';

    public static function regla(): Password
    {
        return Password::min(10)->mixedCase()->letters()->numbers();
    }
}
