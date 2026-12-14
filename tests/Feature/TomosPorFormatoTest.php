<?php

namespace Tests\Feature;

use App\Models\Catalogos\FormatoLibro;
use App\Models\Libro;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Numeración de tomos por formato y archivos que se conservan cuando el formulario falla. */
class TomosPorFormatoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
    }

    private function datos(string $formato, string $isbn, array $extra = []): array
    {
        $base = Libro::with('autores')->firstOrFail();

        return $extra + [
            'isbn' => $isbn, 'titulo' => 'Saga de prueba, tomo 1', 'categoriaId' => $base->categoriaId,
            'formatoLibroId' => FormatoLibro::idDe($formato), 'precioVenta' => 100, 'autores' => $base->autores->pluck('autorId')->all(),
            'sagaNueva' => 'Saga de prueba', 'numeroTomo' => 1,
        ] + ($formato === 'DIGITAL'
            ? ['archivo' => UploadedFile::fake()->createWithContent('obra.pdf', "%PDF-1.4\n1 0 obj << >> endobj\n%%EOF")]
            : ['editorial' => 'Editorial', 'anioPublicacion' => 2020, 'paginas' => 100, 'existenciasFisicas' => 2]);
    }

    public function test_el_mismo_tomo_existe_en_fisico_y_en_digital_pero_no_dos_veces_en_un_formato(): void
    {
        $this->post('/libros', $this->datos('DIGITAL', '9789992622221'))->assertSessionHasNoErrors();
        $digital = Libro::where('isbn', '9789992622221')->firstOrFail();

        $this->post('/libros', $this->datos('FISICO', '9789992622238', ['edicionVinculadaId' => $digital->libroId]))->assertSessionHasNoErrors();
        $fisico = Libro::where('isbn', '9789992622238')->firstOrFail();
        $this->assertSame($digital->libroId, $fisico->edicionVinculadaId);

        $this->post('/libros', $this->datos('FISICO', '9789992622245'))->assertSessionHasErrors(['numeroTomo' => 'Esa saga ya tiene ese tomo en este formato.']);

        // En la ficha, el tomo 1 sale una sola vez: el de la edición que se está viendo.
        $tomos = $this->get('/tienda/'.$fisico->libroId)->assertOk()->viewData('tomos');
        $this->assertSame([$fisico->libroId], $tomos->pluck('libroId')->all());
    }

    public function test_la_portada_y_el_pdf_elegidos_se_conservan_tras_un_error(): void
    {
        $datos = $this->datos('DIGITAL', '9789992633333', ['portada' => UploadedFile::fake()->image('tapa.jpg', 300, 450), 'precioVenta' => '']);

        $this->from('/libros/create')->post('/libros', $datos)->assertSessionHasErrors('precioVenta');
        $claves = ['portadaPendiente' => old('portadaPendiente'), 'archivoPendiente' => old('archivoPendiente')];
        $this->assertNotEmpty($claves['portadaPendiente']);
        $this->assertNotEmpty($claves['archivoPendiente']);
        $this->get('/libros/create')->assertOk()->assertSee('tapa.jpg')->assertSee('obra.pdf')->assertSee('data:image/jpeg;base64', false);

        // Se corrige el precio sin volver a elegir los archivos.
        unset($datos['portada'], $datos['archivo']);
        $this->post('/libros', $claves + ['precioVenta' => 90] + $datos)->assertSessionHasNoErrors();
        $libro = Libro::where('isbn', '9789992633333')->firstOrFail();
        Storage::disk('local')->assertExists($libro->rutaPortada);
        Storage::disk('local')->assertExists($libro->rutaArchivoDigital);
        $this->assertSame([], Storage::disk('local')->files('pendientes'));
    }
}
