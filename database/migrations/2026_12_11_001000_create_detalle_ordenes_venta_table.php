<?php

use App\Support\RestriccionSql;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Líneas de una orden de venta. Forman parte de la orden: se reemplazan junto
 * con ella mientras está PENDIENTE, por eso no tienen auditoría ni borrado suave
 * propios (la orden los tiene).
 * precioUnitario es el precio pactado (histórico); subtotalLinea lo calcula MySQL.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalleOrdenesVenta', function (Blueprint $table) {
            $table->id('detalleOrdenVentaId');
            $table->foreignId('ordenVentaId')
                ->constrained('ordenesVenta', 'ordenVentaId')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('libroId')->index()
                ->constrained('libros', 'libroId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('modalidadLibroId')->index()
                ->constrained('modalidadesLibro', 'modalidadLibroId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('cantidad');
            $table->decimal('precioUnitario', 10, 2);
            $table->decimal('subtotalLinea', 10, 2)->storedAs('cantidad * precioUnitario');
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();

            $table->unique(['ordenVentaId', 'libroId', 'modalidadLibroId'], 'uqDetalleOrdenesVentaLinea');
        });

        RestriccionSql::check('detalleOrdenesVenta', 'ckDetalleOrdenesVentaCantidad', 'cantidad > 0');
        RestriccionSql::check('detalleOrdenesVenta', 'ckDetalleOrdenesVentaPrecio', 'precioUnitario >= 0');
    }

    public function down(): void
    {
        Schema::dropIfExists('detalleOrdenesVenta');
    }
};
