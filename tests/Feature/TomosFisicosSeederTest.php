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
        $isbns = collect(TomosFisicosSeeder::SAGAS)->flatMap(fn ($s) => collect($s['tomos'])->map(fn ($t) => $t[0]))->values();
        $this->assertSame($isbns->count(), Libro::whereIn('isbn', $isbns)->count());

        $this->seed(TomosFisicosSeeder::class); // repetir no duplica
        $this->assertSame($isbns->count(), Libro::whereIn('isbn', $isbns)->count());

        foreach (TomosFisicosSeeder::SAGAS as $saga => $datos) {
            if ($datos['unico'] ?? false) {
                $this->assertNull(Libro::where('titulo', $saga)->firstOrFail()->saga); // un título único no forma saga

                continue;
            }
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
