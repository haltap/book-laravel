<?php

namespace Tests\Feature;

use App\Models\Libro;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Los filtros del catálogo trabajan juntos y no se pierden al paginar. */
class FiltrosCatalogoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    private function libros(string $consulta)
    {
        return $this->get('/?per_page=50&'.$consulta)->assertOk()->viewData('libros');
    }

    public function test_el_formato_incluye_los_hibridos_en_ambos_lados(): void
    {
        $digitales = $this->libros('formato=DIGITAL');
        $fisicos = $this->libros('formato=FISICO');

        $this->assertTrue($digitales->isNotEmpty() && $fisicos->isNotEmpty());
        $this->assertTrue($digitales->every(fn (Libro $l) => $l->formato->permiteDigital));
        $this->assertTrue($fisicos->every(fn (Libro $l) => $l->formato->permiteFisico));
    }

    public function test_precio_anio_y_disponibilidad_se_combinan(): void
    {
        $this->assertTrue($this->libros('precio_min=300&precio_max=420')
            ->every(fn (Libro $l) => $l->precioVenta >= 300 && $l->precioVenta <= 420));

        $anio = Libro::whereNotNull('anioPublicacion')->value('anioPublicacion');
        $this->assertTrue($this->libros("anio={$anio}")->every(fn (Libro $l) => $l->anioPublicacion === $anio));

        $agotados = $this->libros('disponibilidad=agotado');
        $this->assertTrue($agotados->isNotEmpty());
        $this->assertTrue($agotados->every(fn (Libro $l) => $l->disponibilidad === Libro::AGOTADO));

        $combinado = $this->libros('formato=FISICO&disponibilidad=disponible&precio_max=400&orden=menor');
        $this->assertTrue($combinado->every(fn (Libro $l) => $l->formato->permiteFisico && $l->precioVenta <= 400 && ($l->existenciasFisicas > 0 || $l->formato->permiteDigital)));
        $this->assertSame($combinado->pluck('precioVenta')->sort()->values()->all(), $combinado->pluck('precioVenta')->values()->all());
    }

    public function test_los_filtros_activos_se_muestran_y_se_conservan_al_paginar(): void
    {
        $this->get('/?formato=FISICO&precio_max=900&per_page=10')
            ->assertOk()
            ->assertSee('Filtros activos')
            ->assertSee('Formato: Físico')
            ->assertSee('Precio: hasta L 900')
            ->assertSee('Limpiar filtros')
            ->assertSee('formato=FISICO', false)
            ->assertSee('precio_max=900', false);

        $this->get('/?precio_min=900000')->assertOk()->assertSee('No hay libros que cumplan todos los filtros');
    }

    public function test_el_rango_de_precio_se_valida(): void
    {
        $this->get('/?precio_min=500&precio_max=100')->assertSessionHasErrors('precio_max');
        $this->get('/?disponibilidad=otra')->assertSessionHasErrors('disponibilidad');
    }

    public function test_la_busqueda_incluye_la_editorial(): void
    {
        $libro = Libro::whereNotNull('editorial')->firstOrFail();

        $this->assertTrue($this->libros('q='.urlencode($libro->editorial))->contains('libroId', $libro->libroId));
    }

    public function test_el_anio_se_filtra_por_rango_y_no_hay_selector_por_pagina(): void
    {
        $anios = Libro::whereNotNull('anioPublicacion')->distinct()->pluck('anioPublicacion')->sort()->values();
        [$a, $b] = [$anios->first(), $anios->last()];

        $this->assertTrue($this->libros("anio_desde={$b}")->every(fn (Libro $l) => $l->anioPublicacion >= $b));
        $this->assertTrue($this->libros("anio_hasta={$a}")->every(fn (Libro $l) => $l->anioPublicacion <= $a));
        // Con los extremos invertidos se intercambian en lugar de dar error.
        $this->assertTrue($this->libros("anio_desde={$b}&anio_hasta={$a}")->every(fn (Libro $l) => $l->anioPublicacion >= $a && $l->anioPublicacion <= $b));

        $this->get('/?anio_desde=abc')->assertSessionHasErrors('anio_desde');
        $this->get('/?anio_hasta=3000')->assertSessionHasErrors('anio_hasta');

        $this->get('/')->assertOk()
            ->assertDontSee('Por página')->assertDontSee('name="per_page"', false)
            ->assertSee('name="anio_desde"', false)->assertSee('name="anio_hasta"', false);
    }
}
