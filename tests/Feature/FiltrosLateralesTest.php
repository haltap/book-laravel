<?php

namespace Tests\Feature;

use App\Models\Libro;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\TomosFisicosSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** El catálogo del cliente lleva los filtros en una columna lateral y ordena los tomos por saga. */
class FiltrosLateralesTest extends TestCase
{
    use RefreshDatabase;

    public function test_los_filtros_van_en_una_columna_lateral_y_los_tomos_salen_en_orden(): void
    {
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
        $this->seed(TomosFisicosSeeder::class);

        $this->get('/')->assertOk()
            ->assertSee('<aside', false)
            ->assertSee('data-filtros-boton', false)
            ->assertSee('id="panel-filtros"', false);

        $this->get('/?q=Kaiju')->assertOk()
            ->assertSeeInOrder(['Kaiju No. 8, tomo 2', 'Kaiju No. 8, tomo 9', 'Kaiju No. 8, tomo 10']);
    }

    public function test_una_saga_de_mas_de_cinco_tomos_ofrece_mostrar_mas_y_una_corta_no(): void
    {
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
        $this->seed(TomosFisicosSeeder::class);

        $primero = Libro::where('saga', 'Hell\'s Paradise')->where('numeroTomo', 1)->firstOrFail(); // 13 tomos
        $respuesta = $this->get('/tienda/'.$primero->libroId)->assertOk()->assertSee('data-mostrar-mas', false)->assertSee('Mostrar más (8)');
        $this->assertSame(8, substr_count($respuesta->getContent(), 'data-tomo-extra'));

        $ultimo = Libro::where('saga', 'Hell\'s Paradise')->where('numeroTomo', 13)->firstOrFail();
        // También al entrar por el último: entra plegada y ese tomo queda a la vista.
        $respuesta = $this->get('/tienda/'.$ultimo->libroId)->assertOk()->assertDontSee('Mostrar menos')->assertSee('Mostrar más (7)')->assertSee('Estás aquí');
        $this->assertSame(7, substr_count($respuesta->getContent(), 'data-tomo-extra'));

        $corta = Libro::where('saga', 'Soul Eater')->where('numeroTomo', 1)->firstOrFail(); // 4 tomos
        $this->get('/tienda/'.$corta->libroId)->assertOk()->assertDontSee('data-mostrar-mas', false);
    }
}
