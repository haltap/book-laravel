<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

/**
 * php artisan migrate --seed   (o db:seed)
 *
 * 1. Catálogos de valores y secuencias (necesarios para funcionar).
 * 2. Usuario de demostración (solo fuera de producción).
 * 3. Datos de demostración, creados en nombre de ese usuario para que ModelBase
 *    registre creadoPor. Los eventos del modelo NO se desactivan.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CatalogosSeeder::class);

        if (app()->environment('production')) {
            return;
        }

        $this->call(UsuarioDemoSeeder::class);

        $actor = User::where('email', UsuarioDemoSeeder::CORREO)->firstOrFail();
        try {
            Auth::setUser($actor);
            $this->call(DatosMaestrosSeeder::class);
            $this->call(OrdenesVentaSeeder::class);
            $this->call(FacturasSeeder::class);
            $this->call(ReposicionesSeeder::class);
            $this->call(LicenciasSeeder::class);
            $this->call(SeguimientosSeeder::class);
            $this->call(ClienteDemoSeeder::class);
        } finally {
            Auth::forgetGuards();
        }
    }
}
