<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Libro;
use App\Models\SeguimientoLibro;
use App\Models\User;
use Database\Seeders\ReposicionesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeguimientoWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->withoutVite();
        $this->seed();
        Mail::fake(); // después del seeder, que ya envía avisos
        $this->actingAs(User::firstOrFail());
    }

    public function test_exige_sesion(): void
    {
        auth()->logout();
        $this->get('/seguimientos')->assertRedirect('/login');
    }

    public function test_listado_resumen_y_tabla_ajax(): void
    {
        $this->get('/seguimientos?tipo=FAVORITO&per_page=10')->assertOk()
            ->assertSee('Agotados más esperados')->assertSee(ReposicionesSeeder::LIBRO_EN_BORRADOR)->assertSee('tipo=FAVORITO', false);
        $this->get('/seguimientos?q=zzzz', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertSee('No se encontraron solicitudes')->assertDontSee('<html', false);
    }

    public function test_crear_editar_y_eliminar_desde_pantallas(): void
    {
        $libro = Libro::where('titulo', ReposicionesSeeder::LIBRO_EN_BORRADOR)->firstOrFail();
        $cliente = Cliente::whereDoesntHave('seguimientos', fn ($q) => $q->withTrashed()->where('libroId', $libro->libroId))->firstOrFail();

        $this->get('/seguimientos/create')->assertOk()->assertSee('agotado');
        $this->post('/seguimientos', ['clienteId' => $cliente->clienteId, 'libroId' => $libro->libroId, 'tipo' => 'EN_ESPERA'])
            ->assertSessionHas('status');
        $seguimiento = SeguimientoLibro::latest('seguimientoLibroId')->firstOrFail();

        $this->get("/seguimientos/{$seguimiento->seguimientoLibroId}")->assertOk()->assertSee('sigue agotado');
        $this->get("/seguimientos/{$seguimiento->seguimientoLibroId}/edit")->assertOk();
        $this->put("/seguimientos/{$seguimiento->seguimientoLibroId}", ['tipo' => 'FAVORITO'])->assertSessionHas('status');

        $this->delete("/seguimientos/{$seguimiento->seguimientoLibroId}")->assertRedirect('/seguimientos');
    }

    public function test_errores_de_validacion(): void
    {
        $this->from('/seguimientos/create')->post('/seguimientos', ['tipo' => 'OTRO'])
            ->assertRedirect('/seguimientos/create')->assertSessionHasErrors(['clienteId', 'libroId', 'tipo']);
    }
}
