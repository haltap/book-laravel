<?php

namespace Tests\Feature;

use App\Models\Catalogos\FormatoLibro;
use App\Models\Libro;
use App\Models\User;
use App\Support\Isbn;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Vínculo entre la edición impresa y la digital de un libro, y el selector de la ficha. */
class EdicionesVinculadasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    private function fisico(): Libro
    {
        return Libro::whereHas('formato', fn ($f) => $f->where('permiteFisico', true)->where('permiteDigital', false))
            ->whereNull('edicionVinculadaId')->firstOrFail();
    }

    private function datosDigital(Libro $base, array $extra = []): array
    {
        return $extra + [
            'isbn' => '9789992611111',
            'titulo' => $base->titulo.' (edición digital)',
            'categoriaId' => $base->categoriaId,
            'formatoLibroId' => FormatoLibro::idDe('DIGITAL'),
            'precioVenta' => 120,
            'autores' => $base->autores->pluck('autorId')->all(),
            'archivo' => UploadedFile::fake()->create('obra.pdf', 100, 'application/pdf'),
        ];
    }

    public function test_al_crear_la_edicion_digital_se_vincula_en_ambos_sentidos_y_la_ficha_ofrece_el_cambio(): void
    {
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $fisico = $this->fisico();

        $this->post('/libros', $this->datosDigital($fisico, ['edicionVinculadaId' => $fisico->libroId]))->assertSessionHasNoErrors();
        $digital = Libro::where('isbn', '9789992611111')->firstOrFail();

        $this->assertSame($fisico->libroId, $digital->edicionVinculadaId);
        $this->assertSame($digital->libroId, $fisico->fresh()->edicionVinculadaId);

        foreach ([$fisico, $digital] as $libro) {
            $this->get('/tienda/'.$libro->libroId)->assertOk()->assertSee('data-edicion', false)->assertSee('Digital')->assertSee('Físico');
        }

        // Al desvincular desde el digital, el selector desaparece de las dos fichas.
        $this->put("/libros/{$digital->libroId}", $this->datosDigital($fisico, ['isbn' => '9789992611111', 'edicionVinculadaId' => '']))->assertSessionHasNoErrors();
        $this->assertNull($fisico->fresh()->edicionVinculadaId);
        $this->get('/tienda/'.$fisico->libroId)->assertOk()->assertDontSee('data-edicion', false);
    }

    public function test_sin_vinculo_la_ficha_no_muestra_el_selector(): void
    {
        $this->get('/tienda/'.$this->fisico()->libroId)->assertOk()->assertDontSee('data-edicion', false);
    }

    public function test_solo_se_vincula_fisico_con_digital_y_sin_repetir_pareja(): void
    {
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $fisico = $this->fisico();
        $otroFisico = Libro::whereHas('formato', fn ($f) => $f->where('permiteFisico', true)->where('permiteDigital', false))
            ->whereKeyNot($fisico->libroId)->firstOrFail();

        // Dos ediciones del mismo formato no se vinculan.
        $this->post('/libros', $this->datosDigital($fisico, [
            'formatoLibroId' => FormatoLibro::idDe('FISICO'), 'editorial' => 'Editorial', 'anioPublicacion' => 2020,
            'paginas' => 100, 'existenciasFisicas' => 3, 'edicionVinculadaId' => $otroFisico->libroId,
        ]))->assertSessionHasErrors('edicionVinculadaId');

        // Un libro híbrido no se vincula.
        $hibrido = Libro::whereHas('formato', fn ($f) => $f->where('permiteFisico', true)->where('permiteDigital', true))->firstOrFail();
        $this->post('/libros', $this->datosDigital($fisico, ['edicionVinculadaId' => $hibrido->libroId]))->assertSessionHasErrors('edicionVinculadaId');

        // Una pareja ya vinculada no se reutiliza.
        $this->post('/libros', $this->datosDigital($fisico, ['edicionVinculadaId' => $fisico->libroId]))->assertSessionHasNoErrors();
        $this->post('/libros', $this->datosDigital($fisico, ['isbn' => '9789992622222', 'edicionVinculadaId' => $fisico->libroId]))->assertSessionHasErrors('edicionVinculadaId');
    }

    public function test_el_formulario_ofrece_el_campo_de_vinculo(): void
    {
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $this->get('/libros/create')->assertOk()->assertSee('Vincular con la otra edición')->assertSee('name="edicionVinculadaId"', false);
    }

    public function test_el_isbn_se_genera_solo_cuando_se_deja_vacio_y_es_valido(): void
    {
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $base = $this->fisico();

        $propuesto = $this->getJson('/libros/isbn-nuevo')->assertOk()->json('isbn');
        $this->assertTrue(Isbn::esValido13($propuesto));
        $this->assertStringStartsWith(Isbn::PREFIJO_INTERNO, $propuesto);

        $this->post('/libros', $this->datosDigital($base, ['isbn' => '']))->assertSessionHasNoErrors();
        $this->post('/libros', $this->datosDigital($base, ['isbn' => '', 'titulo' => 'Otra edición digital']))->assertSessionHasNoErrors();

        $generados = Libro::where('isbn', 'like', Isbn::PREFIJO_INTERNO.'%')->pluck('isbn');
        $this->assertCount(2, $generados);
        $this->assertCount(2, $generados->unique());
        $this->assertTrue($generados->every(fn ($isbn) => Isbn::esValido13($isbn)));

        // Al editar, el ISBN sigue siendo obligatorio.
        $libro = Libro::where('isbn', $propuesto)->first() ?? Libro::where('isbn', $generados->first())->firstOrFail();
        $this->put("/libros/{$libro->libroId}", $this->datosDigital($base, ['isbn' => '', 'edicionVinculadaId' => '']))->assertSessionHasErrors('isbn');

        $this->get('/libros/create')->assertOk()->assertSee('data-generar', false)->assertSee('Generar');
    }
}
