<?php

namespace Tests\Feature;

use App\Models\Libro;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Ficha del libro: saga con orden, obra única y recomendaciones distintas del libro actual. */
class FichaLibroTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_la_saga_lista_los_tomos_en_ambos_ordenes(): void
    {
        $tomo1 = Libro::where('saga', 'Aventuras del trópico')->where('numeroTomo', 1)->firstOrFail();

        $this->get('/tienda/'.$tomo1->libroId)->assertOk()
            ->assertSee('Saga «Aventuras del trópico»')->assertSee('Estás aquí')->assertSee('Desde el final')
            ->assertSeeInOrder(['Tomo 1', 'Tomo 2', 'Tomo 3']);
        $this->get('/tienda/'.$tomo1->libroId.'?orden=final')->assertOk()->assertSeeInOrder(['Tomo 3', 'Tomo 2', 'Tomo 1']);
    }

    public function test_una_obra_unica_no_muestra_la_seccion_de_saga_y_las_recomendaciones_excluyen_el_libro_actual(): void
    {
        $unico = Libro::whereNull('saga')->firstOrFail();

        $respuesta = $this->get('/tienda/'.$unico->libroId)->assertOk()->assertDontSee('id="saga"', false)->assertSee('Libros recomendados');
        $recomendados = $respuesta->viewData('recomendados');
        $this->assertLessThanOrEqual(6, $recomendados->count());
        $this->assertFalse($recomendados->contains('libroId', $unico->libroId));
        $this->assertSame($recomendados->count(), $recomendados->unique('libroId')->count());
    }

    public function test_sin_otros_libros_no_hay_recomendaciones_ni_error(): void
    {
        $solo = Libro::firstOrFail();
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        Libro::where('libroId', '!=', $solo->libroId)->get()->each->delete();

        $this->get('/tienda/'.$solo->libroId)->assertOk()->assertDontSee('Libros recomendados');
    }
}
