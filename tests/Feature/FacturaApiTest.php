<?php

namespace Tests\Feature;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoLicencia;
use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\MetodoPago;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Libro;
use App\Models\LicenciaLectura;
use App\Models\SeguimientoLibro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FacturaApiTest extends TestCase
{
    use RefreshDatabase;

    private Cliente $cliente;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Sanctum::actingAs(User::firstOrFail());
        $this->cliente = Cliente::orderBy('clienteId')->firstOrFail();
    }

    private function libro(string $titulo): Libro
    {
        return Libro::where('titulo', $titulo)->firstOrFail();
    }

    /** Crea y confirma una orden con 2 físicos de «Prisión verde» (L 350) y el digital «Bases de datos con MySQL» (L 520). */
    private function ordenConfirmada(): int
    {
        $id = $this->postJson('/api/ordenes', [
            'clienteId' => $this->cliente->clienteId,
            'detalles' => [
                ['libroId' => $this->libro('Prisión verde')->libroId, 'modalidadLibroId' => ModalidadLibro::idDe(ModalidadLibro::FISICA), 'cantidad' => 2],
                ['libroId' => $this->libro('Bases de datos con MySQL')->libroId, 'modalidadLibroId' => ModalidadLibro::idDe(ModalidadLibro::DIGITAL), 'cantidad' => 1],
            ],
        ])->assertCreated()->json('data.ordenVentaId');
        $this->patchJson("/api/ordenes/{$id}/estado", ['estado' => EstadoOrden::CONFIRMADA])->assertOk();

        return $id;
    }

    private function emitir(int $ordenId, float $descuento = 0): int
    {
        return $this->postJson('/api/facturas', [
            'ordenVentaId' => $ordenId,
            'metodoPagoId' => MetodoPago::idDe(MetodoPago::TARJETA),
            'descuento' => $descuento,
        ])->assertCreated()->json('data.facturaId');
    }

    public function test_requiere_token(): void
    {
        $this->app['auth']->forgetGuards();
        $this->withHeaders(['Authorization' => ''])->getJson('/api/facturas')->assertUnauthorized();
    }

    public function test_lista_con_busqueda_filtros_y_paginacion(): void
    {
        $total = Factura::count();
        $this->getJson('/api/facturas?per_page=10')->assertOk()->assertJsonPath('meta.total', $total);

        $pagadas = Factura::whereHas('estado', fn ($q) => $q->where('codigo', EstadoFactura::PAGADA))->count();
        $this->getJson('/api/facturas?estado=PAGADA&per_page=50')->assertOk()->assertJsonPath('meta.total', $pagadas);

        $factura = Factura::with('orden')->orderBy('facturaId')->firstOrFail();
        $this->getJson('/api/facturas?q='.$factura->orden->numeroOrden)
            ->assertOk()->assertJsonPath('data.0.numeroFactura', $factura->numeroFactura);

        $this->getJson('/api/facturas?metodo_pago=CHEQUE')->assertUnprocessable()->assertJsonValidationErrors(['metodo_pago']);
    }

    public function test_emite_con_isv_copia_fiscal_y_orden_facturada(): void
    {
        $ordenId = $this->ordenConfirmada();
        $siguiente = Factura::count() + 1;

        $respuesta = $this->postJson('/api/facturas', [
            'ordenVentaId' => $ordenId, 'metodoPagoId' => MetodoPago::idDe(MetodoPago::TARJETA), 'descuento' => 20,
        ]);

        // Subtotal 1220, descuento 20, ISV 15 % de 1200 = 180, total 1380.
        $respuesta->assertCreated()
            ->assertJsonPath('data.numeroFactura', '000-001-01-'.str_pad((string) $siguiente, 8, '0', STR_PAD_LEFT))
            ->assertJsonPath('data.subtotal', '1220.00')
            ->assertJsonPath('data.impuesto', '180.00')
            ->assertJsonPath('data.total', '1380.00')
            ->assertJsonPath('data.nombreCliente', $this->cliente->nombreCompleto)
            ->assertJsonPath('data.estado.codigo', EstadoFactura::EMITIDA)
            ->assertJsonCount(2, 'data.detalles');
        $this->getJson("/api/ordenes/{$ordenId}")->assertJsonPath('data.estado.codigo', EstadoOrden::FACTURADA);
    }

    public function test_no_emite_dos_veces_ni_de_una_orden_pendiente(): void
    {
        $ordenId = $this->ordenConfirmada();
        $this->emitir($ordenId);

        $this->postJson('/api/facturas', ['ordenVentaId' => $ordenId, 'metodoPagoId' => MetodoPago::idDe(MetodoPago::EFECTIVO)])
            ->assertUnprocessable()->assertJsonValidationErrors(['ordenVentaId']);

        $pendiente = $this->postJson('/api/ordenes', [
            'clienteId' => $this->cliente->clienteId,
            'detalles' => [['libroId' => $this->libro('El vampiro')->libroId, 'modalidadLibroId' => ModalidadLibro::idDe(ModalidadLibro::FISICA), 'cantidad' => 1]],
        ])->json('data.ordenVentaId');
        $this->postJson('/api/facturas', ['ordenVentaId' => $pendiente, 'metodoPagoId' => MetodoPago::idDe(MetodoPago::EFECTIVO)])
            ->assertUnprocessable()->assertJsonValidationErrors(['ordenVentaId']);
    }

    public function test_descuento_mayor_que_subtotal(): void
    {
        $this->postJson('/api/facturas', [
            'ordenVentaId' => $this->ordenConfirmada(), 'metodoPagoId' => MetodoPago::idDe(MetodoPago::EFECTIVO), 'descuento' => 5000,
        ])->assertUnprocessable()->assertJsonValidationErrors(['descuento']);
    }

    public function test_pagar_activa_licencias_y_marca_seguimientos_comprados(): void
    {
        $digital = $this->libro('Bases de datos con MySQL');
        $this->actingAs(User::firstOrFail());
        $seguimiento = new SeguimientoLibro([
            'clienteId' => $this->cliente->clienteId,
            'libroId' => $digital->libroId,
            'tipoSeguimientoId' => TipoSeguimiento::idDe(TipoSeguimiento::FAVORITO),
            'estadoNotificacionId' => EstadoNotificacion::idDe(EstadoNotificacion::PENDIENTE),
            'fechaRegistro' => now(),
        ]);
        $seguimiento->codigoSolicitud = 'SOL-PRUEBA';
        $seguimiento->save();

        $facturaId = $this->emitir($this->ordenConfirmada());
        $this->postJson("/api/facturas/{$facturaId}/pagar")
            ->assertOk()
            ->assertJsonPath('data.estado.codigo', EstadoFactura::PAGADA)
            ->assertJsonCount(1, 'data.licencias')
            ->assertJsonPath('data.licencias.0.estado', EstadoLicencia::ACTIVA);

        $this->assertSame(EstadoNotificacion::idDe(EstadoNotificacion::COMPRADO), $seguimiento->fresh()->estadoNotificacionId);
        $this->postJson("/api/facturas/{$facturaId}/pagar")->assertUnprocessable()->assertJsonValidationErrors(['estado']);
    }

    public function test_anular_revoca_licencias_cancela_orden_y_devuelve_existencias(): void
    {
        $fisico = $this->libro('Prisión verde');
        $antes = $fisico->existenciasFisicas;
        $ordenId = $this->ordenConfirmada();
        $facturaId = $this->emitir($ordenId);
        $this->postJson("/api/facturas/{$facturaId}/pagar")->assertOk();
        $this->assertSame($antes - 2, $fisico->fresh()->existenciasFisicas);

        $this->postJson("/api/facturas/{$facturaId}/anular", ['motivoAnulacion' => ''])
            ->assertUnprocessable()->assertJsonValidationErrors(['motivoAnulacion']);

        $this->postJson("/api/facturas/{$facturaId}/anular", ['motivoAnulacion' => 'Cliente devolvió el pedido'])
            ->assertOk()->assertJsonPath('data.estado.codigo', EstadoFactura::ANULADA)
            ->assertJsonPath('data.licencias.0.estado', EstadoLicencia::REVOCADA);

        $this->assertSame($antes, $fisico->fresh()->existenciasFisicas);
        $this->getJson("/api/ordenes/{$ordenId}")->assertJsonPath('data.estado.codigo', EstadoOrden::CANCELADA);

        // Volver a comprar reactiva la misma licencia (una por cliente y libro).
        $this->postJson("/api/facturas/{$this->emitir($this->ordenConfirmada())}/pagar")->assertOk();
        $this->assertSame(1, LicenciaLectura::where('clienteId', $this->cliente->clienteId)
            ->where('libroId', $this->libro('Bases de datos con MySQL')->libroId)
            ->where('estadoLicenciaId', EstadoLicencia::idDe(EstadoLicencia::ACTIVA))->count());
    }

    public function test_corrige_solo_datos_no_monetarios_y_solo_si_esta_emitida(): void
    {
        $facturaId = $this->emitir($this->ordenConfirmada());

        $this->putJson("/api/facturas/{$facturaId}", ['metodoPagoId' => MetodoPago::idDe(MetodoPago::EFECTIVO), 'rtnIdentidadCliente' => '123'])
            ->assertUnprocessable()->assertJsonValidationErrors(['rtnIdentidadCliente']);

        // La orden lleva un libro digital: no puede pasar a efectivo.
        $this->putJson("/api/facturas/{$facturaId}", ['metodoPagoId' => MetodoPago::idDe(MetodoPago::EFECTIVO)])
            ->assertUnprocessable()->assertJsonValidationErrors(['metodoPagoId']);

        $this->putJson("/api/facturas/{$facturaId}", [
            'metodoPagoId' => MetodoPago::idDe(MetodoPago::TARJETA), 'rtnIdentidadCliente' => '08011990123456', 'total' => 1,
        ])->assertOk()
            ->assertJsonPath('data.metodoPago.codigo', MetodoPago::TARJETA)
            ->assertJsonPath('data.rtnIdentidadCliente', '08011990123456')
            ->assertJsonPath('data.total', '1403.00');

        $this->postJson("/api/facturas/{$facturaId}/pagar", ['montoRecibido' => 999999])->assertOk();
        $this->putJson("/api/facturas/{$facturaId}", ['metodoPagoId' => MetodoPago::idDe(MetodoPago::TARJETA)])
            ->assertUnprocessable()->assertJsonValidationErrors(['estado']);
    }

    public function test_solo_elimina_facturas_anuladas(): void
    {
        $facturaId = $this->emitir($this->ordenConfirmada());
        $this->deleteJson("/api/facturas/{$facturaId}")->assertUnprocessable();

        $this->postJson("/api/facturas/{$facturaId}/anular", ['motivoAnulacion' => 'Error de digitación'])->assertOk();
        $this->deleteJson("/api/facturas/{$facturaId}")->assertNoContent();
        $this->getJson("/api/facturas/{$facturaId}")->assertNotFound();
        $this->assertSoftDeleted('facturas', ['facturaId' => $facturaId], deletedAtColumn: 'fechaEliminacion');
    }
}
