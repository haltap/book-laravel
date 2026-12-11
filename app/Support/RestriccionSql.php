<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Agrega restricciones CHECK desde las migraciones.
 *
 * MySQL 8.0.16+ y MariaDB 10.2+ las aplican. SQLite (base de pruebas) no permite
 * agregarlas con ALTER TABLE, por eso ahí se omiten: las mismas reglas también se
 * validan en los Form Requests y servicios de Laravel.
 */
class RestriccionSql
{
    public static function check(string $tabla, string $nombre, string $condicion): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE `{$tabla}` ADD CONSTRAINT `{$nombre}` CHECK ({$condicion})");
    }
}
