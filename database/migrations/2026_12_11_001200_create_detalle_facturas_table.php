<?php

use App\Support\RestriccionSql;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Líneas de una factura: copia inmutable del detalle de la orden al facturar.
 * isbn, tituloLibro y precioUnitario se guardan tal como se facturaron.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalleFacturas', function (Blueprint $table) {
            $table->id('detalleFacturaId');
            $table->foreignId('facturaId')
                ->constrained('facturas', 'facturaId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('libroId')->index()
                ->constrained('libros', 'libroId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('modalidadLibroId')->index()
                ->constrained('modalidadesLibro', 'modalidadLibroId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('isbn', 13);
            $table->string('tituloLibro', 200);
            $table->unsignedInteger('cantidad');
            $table->decimal('precioUnitario', 10, 2);
            $table->decimal('subtotalLinea', 10, 2)->storedAs('cantidad * precioUnitario');
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();

            $table->unique(['facturaId', 'libroId', 'modalidadLibroId'], 'uqDetalleFacturasLinea');
        });

        RestriccionSql::check('detalleFacturas', 'ckDetalleFacturasCantidad', 'cantidad > 0');
    }

    public function down(): void
    {
        Schema::dropIfExists('detalleFacturas');
    }
};
