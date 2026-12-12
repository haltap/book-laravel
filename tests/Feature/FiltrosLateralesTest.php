<?php

namespace Tests\Feature;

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
}
