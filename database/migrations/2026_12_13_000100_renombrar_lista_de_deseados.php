<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** «En espera de existencias» pasa a llamarse «Lista de deseados». */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('tiposSeguimiento')->where('codigo', 'EN_ESPERA')->update(['nombre' => 'Lista de deseados']);
    }

    public function down(): void
    {
        DB::table('tiposSeguimiento')->where('codigo', 'EN_ESPERA')->update(['nombre' => 'En espera de existencias']);
    }
};
