<?php

namespace Tests\Feature;

use App\Models\Catalogos\TipoSeguimiento;
use App\Models\Libro;
use App\Models\SeguimientoLibro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoritosYDeseadosTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_corazon_y_la_campana_marcan_y_desmarcan_por_separado(): void
    {
        $this->seed();
        $cliente = User::where('email', 'cliente@book.test')->firstOrFail();
        $this->actingAs($cliente);
        $libro = Libro::where('existenciasFisicas', 0)->get()->first(fn (Libro $l) => $l->formato->permiteFisico);
        SeguimientoLibro::where('libroId', $libro->libroId)->get()->each->delete();

        foreach ([TipoSeguimiento::FAVORITO, TipoSeguimiento::EN_ESPERA] as $tipo) {
            $this->postJson('/guardados', ['libroId' => $libro->libroId, 'tipo' => $tipo])->assertOk()->assertJsonPath('guardado', true);
        }
        $this->get("/tienda/{$libro->libroId}")->assertOk()
            ->assertSee('Guardado')->assertSee('En su lista de deseados')->assertSee('aria-pressed="true"', false);
        $this->get('/mi-estanteria')->assertOk()->assertSee('t-favoritos', false)->assertSee('t-deseados', false);

        $this->postJson('/guardados', ['libroId' => $libro->libroId, 'tipo' => TipoSeguimiento::FAVORITO])
            ->assertOk()->assertJsonPath('guardado', false);
        $this->get("/tienda/{$libro->libroId}")->assertSee('Guardar en favoritos')->assertSee('En su lista de deseados');
    }
}
