<?php

namespace Tests\Feature;

use App\Models\Catalogos\FormatoLibro;
use App\Models\Libro;
use App\Models\LicenciaLectura;
use App\Models\OrdenVenta;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BibliotecaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    private function cliente(): User
    {
        return User::where('email', 'cliente@book.test')->firstOrFail();
    }

    public function test_una_edicion_digital_se_pide_una_sola_vez(): void
    {
        $libro = Libro::where('formatoLibroId', FormatoLibro::idDe('DIGITAL'))->firstOrFail();
        $datos = ['libroId' => $libro->libroId, 'modalidad' => 'DIGITAL', 'cantidad' => 5];
        $this->actingAs($this->cliente());

        $this->post('/carrito', $datos)->assertSessionHasNoErrors();
        $this->assertSame(["{$libro->libroId}-DIGITAL" => 1], session('carrito'));
        $this->get("/tienda/{$libro->libroId}")->assertSee('ya está en su', false)->assertDontSee('Agregar versión digital');

        $this->post('/carrito/pedido')->assertRedirect(route('pago.show', OrdenVenta::max('ordenVentaId')));
        $this->get('/mi-biblioteca')->assertOk()->assertSee('Esperando pago')->assertSee($libro->titulo);
        $this->post('/carrito', $datos)->assertSessionHasErrors('carrito');
        $this->get("/tienda/{$libro->libroId}")->assertSee('Se activará al registrar el pago')->assertDontSee('Agregar versión digital');
    }

    public function test_lo_comprado_se_lee_desde_la_biblioteca(): void
    {
        $licencia = LicenciaLectura::whereHas('estado', fn ($q) => $q->where('codigo', 'ACTIVA'))
            ->whereHas('factura.estado', fn ($q) => $q->where('codigo', 'PAGADA'))->with(['libro', 'cliente'])->firstOrFail();
        $licencia->libro->forceFill(['sinopsis' => 'Una sinopsis de prueba.']);
        Libro::withoutEvents(fn () => $licencia->libro->save());
        Storage::disk('local')->put($licencia->libro->rutaArchivoDigital, '%PDF-1.4');
        $usuario = User::factory()->cliente()->create(['email' => $licencia->cliente->correo]);
        $usuario->forceFill(['clienteId' => $licencia->clienteId])->save();
        $this->actingAs($usuario);
        $id = $licencia->licenciaLecturaId;

        $this->get('/mi-biblioteca')->assertOk()->assertSee($licencia->libro->titulo);
        $this->get("/mi-biblioteca/{$id}")->assertOk()->assertSee('Una sinopsis de prueba.')->assertSee('data-ficha', false);
        $this->get("/mi-estanteria/leer/{$id}")->assertOk()->assertSee('data-lector', false);
        $this->putJson("/mi-estanteria/avance/{$id}", ['paginaActual' => 2, 'porcentajeAvance' => '25.00'])->assertNoContent();
        $this->assertSame(2, $licencia->fresh()->paginaActual);
        $this->get("/tienda/{$licencia->libroId}")->assertSee('Ya en su biblioteca')->assertSee('Leer ahora');
        $this->post('/carrito', ['libroId' => $licencia->libroId, 'modalidad' => 'DIGITAL'])->assertSessionHasErrors('carrito');

        $this->actingAs($this->cliente())->get("/mi-biblioteca/{$id}")->assertNotFound();
    }
}
