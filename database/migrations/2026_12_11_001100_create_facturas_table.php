<?php

use App\Support\RestriccionSql;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Módulo 2: Facturación.
 * Una orden tiene 0..N facturas a lo largo del tiempo, pero como máximo una
 * vigente (no anulada); esa regla la aplica FacturaService.
 * nombreCliente y rtnIdentidadCliente son copia fiscal: la factura conserva los
 * datos con que se emitió aunque el cliente cambie después.
 * impuesto y total son columnas calculadas por la base de datos.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id('facturaId');
            $table->string('numeroFactura', 25)->unique()->comment('Formato 000-001-01-00000001');
            $table->foreignId('ordenVentaId')->index()
                ->constrained('ordenesVenta', 'ordenVentaId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nombreCliente', 150)->index();
            $table->string('rtnIdentidadCliente', 20)->nullable()->index();
            $table->dateTime('fechaEmision')->index();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('tasaImpuesto', 5, 2)->default(15.00)->comment('ISV vigente al emitir (%)');
            $table->decimal('impuesto', 10, 2)
                ->storedAs('ROUND((subtotal - descuento) * tasaImpuesto / 100, 2)');
            $table->decimal('total', 10, 2)
                ->storedAs('subtotal - descuento + ROUND((subtotal - descuento) * tasaImpuesto / 100, 2)');
            $table->foreignId('metodoPagoId')->index()
                ->constrained('metodosPago', 'metodoPagoId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('estadoFacturaId')
                ->constrained('estadosFactura', 'estadoFacturaId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('fechaPago')->nullable();
            $table->dateTime('fechaAnulacion')->nullable();
            $table->string('motivoAnulacion', 255)->nullable();

            $table->integer('creadoPor');
            $table->integer('eliminadoPor')->nullable();
            $table->integer('actualizadoPor')->nullable();
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();
            $table->softDeletes('fechaEliminacion');

            $table->index(['estadoFacturaId', 'fechaEmision']);
        });

        RestriccionSql::check('facturas', 'ckFacturasMontos', 'subtotal >= 0 AND descuento >= 0 AND descuento <= subtotal');
        RestriccionSql::check('facturas', 'ckFacturasTasaImpuesto', 'tasaImpuesto BETWEEN 0 AND 100');
    }

    public function down(): void
    {
        Schema::dropIfExists('facturas');
    }
};
