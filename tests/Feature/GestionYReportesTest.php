<?php

namespace Tests\Feature;

use App\Mail\RestablecerContrasenaMail;
use App\Models\Autor;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\FormatoLibro;
use App\Models\Categoria;
use App\Models\Libro;
use App\Models\Proveedor;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Alta rápida de autores y categorías, fichas completas y reportes del administrador. */
class GestionYReportesTest extends TestCase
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

    public function test_el_libro_crea_autor_y_categoria_nuevos_sin_salir_del_formulario(): void
    {
        $formato = FormatoLibro::where('permiteDigital', true)->where('permiteFisico', false)->firstOrFail();

        $this->post('/libros', [
            'isbn' => '9780000000019', 'titulo' => 'Libro con extras', 'formatoLibroId' => $formato->formatoLibroId,
            'categoriaNueva' => 'Realismo mágico', 'autoresNuevos' => 'Ana Nueva, Beto Nuevo',
            'precioVenta' => 120, 'archivo' => UploadedFile::fake()->create('l.pdf', 50, 'application/pdf'),
            'portada' => UploadedFile::fake()->image('p.jpg', 300, 400),
        ])->assertSessionHasNoErrors();

        $libro = Libro::where('isbn', '9780000000019')->firstOrFail();
        $this->assertSame('Realismo mágico', $libro->categoria->nombre);
        $this->assertEqualsCanonicalizing(['Ana Nueva', 'Beto Nuevo'], $libro->autores->pluck('nombreCompleto')->all());
        $this->assertNotNull($libro->rutaPortada);

        $this->put('/libros/'.$libro->libroId, array_merge($libro->only(['isbn', 'titulo', 'formatoLibroId', 'categoriaId', 'precioVenta']), [
            'autores' => $libro->autores->pluck('autorId')->all(), 'quitarPortada' => 1,
        ]))->assertSessionHasNoErrors();
        $this->assertNull($libro->fresh()->rutaPortada);
    }

    public function test_el_autor_guarda_su_ficha_completa_y_muestra_sus_libros(): void
    {
        $this->post('/autores', [
            'nombreCompleto' => 'Autora Completa', 'nacionalidad' => 'Honduras', 'anioNacimiento' => 1970,
            'biografia' => 'Reseña editorial.', 'activo' => 1, 'foto' => UploadedFile::fake()->image('a.png', 200, 260),
        ])->assertSessionHasNoErrors();

        $autor = Autor::where('nombreCompleto', 'Autora Completa')->firstOrFail();
        $this->assertNotNull($autor->rutaFoto);
        $this->get('/autores/'.$autor->autorId.'/foto')->assertOk();
        $this->get('/autores/'.$autor->autorId)->assertOk()->assertSee('Reseña editorial.')->assertSee('Libros del autor');

        $conLibros = Autor::has('libros')->firstOrFail();
        $this->get('/autores/'.$conLibros->autorId)->assertOk()->assertSee($conLibros->libros->first()->titulo);
    }

    public function test_el_proveedor_guarda_ciudad_direccion_y_notas(): void
    {
        $this->post('/proveedores', [
            'codigo' => 'PRV-X1', 'razonSocial' => 'Distribuidora X', 'rtn' => '08011999123456',
            'ciudad' => 'Choluteca', 'direccion' => 'Barrio El Centro', 'notas' => 'Paga a 30 días.',
            'estadoRegistroId' => EstadoRegistro::idDe('ACTIVO'),
        ])->assertSessionHasNoErrors();

        $id = Proveedor::where('codigo', 'PRV-X1')->firstOrFail()->proveedorId;
        $this->get('/proveedores/'.$id)->assertOk()->assertSee('Paga a 30 días.')->assertSee('Últimas entradas de inventario');
    }

    public function test_los_reportes_filtran_y_exportan_y_solo_los_ve_el_administrador(): void
    {
        $this->get('/reportes')->assertOk()->assertSee('Reportes y analítica')->assertSee('Géneros más vendidos');
        $this->get('/reportes?formato=DIGITAL&categoria='.Categoria::firstOrFail()->categoriaId.'&desde=2020-01-01&hasta=2030-01-01')->assertOk();
        $this->get('/reportes?desde=2026-05-01&hasta=2026-01-01')->assertOk()->assertDontSee('La fecha final no puede ser anterior');
        $this->get('/reportes?exportar=csv')->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');

        auth()->logout();
        $this->actingAs(User::factory()->cliente()->create());
        $this->get('/reportes')->assertForbidden();
    }

    public function test_los_correos_usan_el_diseno_base_con_version_de_texto(): void
    {
        $usuario = User::where('email', 'admin@book.test')->firstOrFail();
        $correo = new RestablecerContrasenaMail($usuario, 'https://book.test/restablecer/abc');
        $correo->assertSeeInHtml('#386641', false);
        $correo->assertSeeInHtml('Elegir una contraseña nueva');
        $correo->assertSeeInText('https://book.test/restablecer/abc');
    }
}
