<?php

namespace Tests\Feature;

use App\Models\Catalogos\MetodoPago;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Libro;
use App\Models\OrdenVenta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DigitalSoloTarjetaTest extends TestCase
{
    use RefreshDatabase;

    public function test_una_orden_digital_queda_lista_para_facturar_y_solo_se_paga_con_tarjeta(): void
    {
        $this->seed();
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $libro = Libro::with('formato')->get()->first(fn (Libro $l) => $l->formato->codigo === 'DIGITAL');

        $this->post('/ordenes', [
            'clienteId' => Cliente::firstOrFail()->clienteId,
            'detalles' => [['libroId' => $libro->libroId, 'modalidadLibroId' => ModalidadLibro::idDe(ModalidadLibro::DIGITAL), 'cantidad' => 1]],
        ])->assertSessionHasNoErrors();
        $orden = OrdenVenta::with('estado')->latest('ordenVentaId')->firstOrFail();
        $this->assertSame('CONFIRMADA', $orden->estado->codigo);

        $html = $this->get('/facturas/create?orden='.$orden->ordenVentaId)->assertOk()->assertSee('solo se paga con tarjeta')->getContent();
        $tarjeta = MetodoPago::idDe(MetodoPago::TARJETA);
        $this->assertMatchesRegularExpression('/<option value="'.$tarjeta.'"\s+selected/', $html);

        $datos = ['ordenVentaId' => $orden->ordenVentaId, 'descuento' => 0];
        $this->post('/facturas', $datos + ['metodoPagoId' => MetodoPago::idDe(MetodoPago::EFECTIVO)])
            ->assertSessionHasErrors('metodoPagoId');
        $this->post('/facturas', $datos + ['metodoPagoId' => $tarjeta])->assertSessionHasNoErrors();
        $this->assertSame($orden->ordenVentaId, Factura::latest('facturaId')->firstOrFail()->ordenVentaId);
    }
}
