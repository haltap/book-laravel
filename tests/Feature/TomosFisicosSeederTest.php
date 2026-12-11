<?php

namespace Tests\Feature;

use App\Models\Libro;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\TomosFisicosSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** El lote de tomos físicos es repetible, agrupa por saga y no rompe las fichas. */
class TomosFisicosSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_lote_crea_los_tomos_una_sola_vez_y_enlaza_las_sagas(): void
    {
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $this->seed(TomosFisicosSeeder::class);
        $total = collect(TomosFisicosSeeder::SAGAS)->sum(fn ($s) => count($s['tomos']));
        $this->assertSame($total, Libro::whereIn('saga', array_keys(TomosFisicosSeeder::SAGAS))->count());

        $this->seed(TomosFisicosSeeder::class); // repetir no duplica
        $this->assertSame($total, Libro::whereIn('saga', array_keys(TomosFisicosSeeder::SAGAS))->count());

        foreach (TomosFisicosSeeder::SAGAS as $saga => $datos) {
            $this->assertSame(count($datos['tomos']), Libro::where('saga', $saga)->distinct('numeroTomo')->count('numeroTomo'));
        }

        $tomo = Libro::where('saga', 'Chainsaw Man')->where('numeroTomo', 1)->firstOrFail();
        $this->assertTrue($tomo->formato->permiteFisico);
        $this->assertGreaterThan(0, $tomo->existenciasFisicas);
        $this->assertSame(['Tatsuki Fujimoto'], $tomo->autores->pluck('nombreCompleto')->all());
        $this->get('/tienda/'.$tomo->libroId)->assertOk()->assertSee('Saga «Chainsaw Man»')->assertSee('Chainsaw Man, tomo 5');
        $takopi = Libro::where('saga', 'El pecado original de Takopi')->where('numeroTomo', 1)->firstOrFail();
        $this->get('/tienda/'.$takopi->libroId)->assertOk()->assertSee('Más de 16 años')->assertSee('Psicológico')->assertSee('Acerca de la clasificación')->assertSee('tomo 2');
        $this->get('/?q=Neverland')->assertOk()->assertSee('The Promised Neverland, tomo 1');
    }
}
