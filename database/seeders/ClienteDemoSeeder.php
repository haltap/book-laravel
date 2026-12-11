<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\CarritoService;
use Illuminate\Database\Seeder;

/** Cliente de demostración de la tienda (solo local): cliente@book.test / Cliente123* */
class ClienteDemoSeeder extends Seeder
{
    public const CORREO = 'cliente@book.test';

    public function run(CarritoService $carrito): void
    {
        if (app()->environment('production')) {
            return;
        }

        $usuario = User::updateOrCreate(['email' => self::CORREO], ['name' => 'Cliente de Prueba', 'password' => 'Cliente123*']);
        $usuario->forceFill(['rol' => User::CLIENTE, 'email_verified_at' => now()])->save();
        $carrito->fichaCliente($usuario);
    }
}
