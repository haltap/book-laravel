<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Libro;
use App\Models\LicenciaLectura;
use App\Models\SeguimientoLibro;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EstanteriaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    /** Cuenta de cliente enlazada con una ficha que ya existe. */
    private function cuentaDe(Cliente $cliente): User
    {
        $usuario = User::factory()->cliente()->create(['email' => $cliente->correo]);
        $usuario->forceFill(['clienteId' => $cliente->clienteId])->save();

        return $usuario;
    }

    private function licenciaLegible(): LicenciaLectura
    {
        return LicenciaLectura::whereHas('estado', fn ($q) => $q->where('codigo', 'ACTIVA'))
            ->whereHas('factura.estado', fn ($q) => $q->where('codigo', 'PAGADA'))->with('libro')->firstOrFail();
    }

    public function test_el_cliente_lee_su_libro_y_ve_su_factura(): void
    {
        $licencia = $this->licenciaLegible();
        Storage::disk('local')->put($licencia->libro->rutaArchivoDigital, '%PDF-1.4');
        $this->actingAs($this->cuentaDe(Cliente::findOrFail($licencia->clienteId)));
        $id = $licencia->licenciaLecturaId;

        $this->get('/mi-estanteria')->assertOk()->assertSee($licencia->libro->titulo);
        $this->get("/mi-estanteria/leer/{$id}")->assertOk();
        $this->get("/mi-estanteria/archivo/{$id}")->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->put("/mi-estanteria/avance/{$id}", ['paginaActual' => 3, 'porcentajeAvance' => 40])->assertSessionHasNoErrors();
        $this->assertSame(3, $licencia->fresh()->paginaActual);
        $this->get("/mis-facturas/{$licencia->facturaId}")->assertOk()->assertSee('Imprimir');
    }

    public function test_no_se_accede_a_lo_de_otro_cliente(): void
    {
        $licencia = $this->licenciaLegible();
        $ajeno = Cliente::where('clienteId', '<>', $licencia->clienteId)->orderBy('clienteId')->firstOrFail();
        $guardado = SeguimientoLibro::where('clienteId', '<>', $ajeno->clienteId)->firstOrFail();
        $this->actingAs($this->cuentaDe($ajeno));

        $this->get("/mi-estanteria/leer/{$licencia->licenciaLecturaId}")->assertNotFound();
        $this->get("/mi-estanteria/archivo/{$licencia->licenciaLecturaId}")->assertNotFound();
        $this->put("/mi-estanteria/avance/{$licencia->licenciaLecturaId}", ['paginaActual' => 1, 'porcentajeAvance' => 1])->assertNotFound();
        $this->get("/mis-facturas/{$licencia->facturaId}")->assertNotFound();
        $this->delete("/guardados/{$guardado->seguimientoLibroId}")->assertNotFound();
        $this->assertNotSoftDeleted($guardado);
    }

    public function test_favoritos_y_lista_de_espera(): void
    {
        $agotado = Libro::where('existenciasFisicas', 0)->whereHas('formato', fn ($q) => $q->where('permiteFisico', true))->firstOrFail();
        $datos = ['libroId' => $agotado->libroId, 'tipo' => 'EN_ESPERA'];

        $this->get("/tienda/{$agotado->libroId}")->assertSee('Avisarme cuando haya existencias');
        $this->post('/guardados', $datos)->assertRedirect('/login');

        $usuario = User::where('email', 'cliente@book.test')->firstOrFail();
        $this->actingAs($usuario)->post('/guardados', $datos)->assertSessionHasNoErrors();
        $this->post('/guardados', ['tipo' => 'FAVORITO'] + $datos)->assertSessionHasNoErrors();
        $this->post('/guardados', $datos)->assertSessionHasErrors('libroId');
        $this->get('/mi-estanteria')->assertSee($agotado->titulo);

        $guardado = SeguimientoLibro::where('clienteId', $usuario->clienteId)->firstOrFail();
        $this->delete("/guardados/{$guardado->seguimientoLibroId}")->assertRedirect(route('estanteria.index'));
        $this->assertSoftDeleted($guardado);
    }

    public function test_la_estanteria_es_solo_para_clientes(): void
    {
        $this->get('/mi-estanteria')->assertRedirect('/login');
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail())->get('/mi-estanteria')->assertForbidden();
    }
}
