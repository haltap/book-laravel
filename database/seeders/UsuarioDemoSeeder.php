<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Usuario de demostración para entorno local. Nunca se crea en producción.
 * Credenciales documentadas en el README: admin@book.test / Admin123*
 */
class UsuarioDemoSeeder extends Seeder
{
    public const CORREO = 'admin@book.test';

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('UsuarioDemoSeeder no se ejecuta en producción.');

            return;
        }

        // El cast "hashed" del modelo User guarda la contraseña con bcrypt.
        $admin = User::updateOrCreate(['email' => self::CORREO], [
            'name' => 'Administrador B.O.O.K.',
            'password' => 'Admin123*',
        ]);
        // rol no es asignable en masa.
        $admin->forceFill(['rol' => User::ADMIN, 'email_verified_at' => now()])->save();
    }
}
