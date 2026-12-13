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

class AvisoLicenciaFacturaTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_factura_solo_habla_de_licencias_cuando_hay_libros_digitales(): void
    {
        $this->seed();
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $libros = Libro::with('formato')->get();

        $fisico = $libros->first(fn (Libro $l) => $l->formato->codigo === 'FISICO' && $l->existenciasFisicas > 0);
        $this->get('/facturas/'.$this->facturar($fisico, ModalidadLibro::FISICA))->assertOk()
            ->assertSee('¿Registrar el pago', false)->assertDontSee('Se activarán las licencias')->assertDontSee('licencias de lectura');

        $digital = $libros->first(fn (Libro $l) => $l->formato->codigo === 'DIGITAL');
        $this->get('/facturas/'.$this->facturar($digital, ModalidadLibro::DIGITAL))->assertOk()
            ->assertSee('Se activarán las licencias');
    }

    private function facturar(Libro $libro, string $modalidad): int
    {
        $this->post('/ordenes', [
            'clienteId' => Cliente::firstOrFail()->clienteId,
            'direccionEnvio' => 'Choluteca',
            'detalles' => [['libroId' => $libro->libroId, 'modalidadLibroId' => ModalidadLibro::idDe($modalidad), 'cantidad' => 1]],
        ])->assertSessionHasNoErrors();
        $orden = OrdenVenta::latest('ordenVentaId')->firstOrFail();
        if (! $orden->soloDigitales()) { // la solo digital ya nace confirmada
            $this->patch("/ordenes/{$orden->ordenVentaId}/estado", ['estado' => 'CONFIRMADA'])->assertSessionHasNoErrors();
        }
        $this->post('/facturas', [
            'ordenVentaId' => $orden->ordenVentaId,
            'metodoPagoId' => MetodoPago::where('codigo', 'TARJETA')->value('metodoPagoId'),
            'descuento' => 0,
        ])->assertSessionHasNoErrors();

        return Factura::latest('facturaId')->firstOrFail()->facturaId;
    }
}
