<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Libro;
use App\Models\LicenciaLectura;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RetirarLibroTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_un_libro_vendido_se_retira_y_el_cliente_lo_conserva(): void
    {
        $licencia = LicenciaLectura::whereHas('estado', fn ($q) => $q->where('codigo', 'ACTIVA'))
            ->whereHas('factura.estado', fn ($q) => $q->where('codigo', 'PAGADA'))
            ->whereHas('libro', fn ($l) => $l->whereDoesntHave('reposiciones'))
            ->with(['libro', 'cliente'])->get()
            ->first(fn (LicenciaLectura $l) => ! \App\Models\DetalleOrdenVenta::where('libroId', $l->libroId)
                ->whereHas('orden.estado', fn ($q) => $q->whereIn('codigo', ['PENDIENTE', 'CONFIRMADA']))->exists());
        $this->assertNotNull($licencia);
        $libro = $licencia->libro;
        Storage::disk('local')->put($libro->rutaArchivoDigital, '%PDF-1.4');
        $admin = User::where('email', 'admin@book.test')->firstOrFail();

        $this->actingAs($admin)->delete("/libros/{$libro->libroId}")->assertSessionHasNoErrors();
        $this->assertSoftDeleted($libro);
        $this->get("/tienda/{$libro->libroId}")->assertNotFound();
        foreach (['/ordenes', '/facturas', '/licencias', '/reposiciones', '/seguimientos', "/licencias/{$licencia->licenciaLecturaId}"] as $ruta) {
            $this->get($ruta)->assertOk();
        }

        $cliente = $this->cuentaDe($licencia->cliente);
        $this->actingAs($cliente)->get('/mi-biblioteca?orden=titulo')->assertOk()->assertSee('Históricos')->assertSee($libro->titulo);
        $this->get('/mi-estanteria')->assertOk()->assertSee($libro->titulo)->assertDontSee("/tienda/{$libro->libroId}\"", false);
        $this->get('/mis-pedidos')->assertOk();
        $this->get("/mi-biblioteca/{$licencia->licenciaLecturaId}")->assertOk();
        $this->get("/mi-estanteria/leer/{$licencia->licenciaLecturaId}")->assertOk();
        $this->get("/mi-estanteria/archivo/{$licencia->licenciaLecturaId}")->assertOk();
    }

    public function test_con_un_pedido_pendiente_todavia_no_se_retira(): void
    {
        $libro = Libro::whereIn('libroId', \App\Models\DetalleOrdenVenta::whereHas('orden.estado', fn ($q) => $q->where('codigo', 'PENDIENTE'))->select('libroId'))->firstOrFail();

        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail())
            ->delete("/libros/{$libro->libroId}")->assertSessionHasErrors('estado');
        $this->assertNotSoftDeleted($libro);
    }

    private function cuentaDe(Cliente $cliente): User
    {
        $usuario = User::factory()->cliente()->create(['email' => $cliente->correo]);
        $usuario->forceFill(['clienteId' => $cliente->clienteId])->save();

        return $usuario;
    }
}
