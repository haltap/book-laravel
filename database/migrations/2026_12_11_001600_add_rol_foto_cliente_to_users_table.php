<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Roles (ADMIN o CLIENTE), foto de perfil y enlace del usuario con su ficha de cliente. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Por defecto sin privilegios: ser ADMIN siempre se asigna a propósito.
            $table->string('rol', 10)->default('CLIENTE')->index();
            $table->string('foto', 255)->nullable();
            $table->unsignedBigInteger('clienteId')->nullable()->unique();
        });

        // Las cuentas que ya existían eran del personal.
        DB::table('users')->update(['rol' => 'ADMIN']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['clienteId']);
            $table->dropIndex(['rol']);
            $table->dropColumn(['rol', 'foto', 'clienteId']);
        });
    }
};
