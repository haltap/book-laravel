<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Efectivo entregado al cobrar una factura en efectivo (el cambio se calcula: recibido - total). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('facturas', function (Blueprint $table) {
            $table->decimal('montoRecibido', 10, 2)->nullable()->after('fechaPago')->comment('Solo pagos en efectivo');
        });
    }

    public function down(): void
    {
        Schema::table('facturas', function (Blueprint $table) {
            $table->dropColumn('montoRecibido');
        });
    }
};
