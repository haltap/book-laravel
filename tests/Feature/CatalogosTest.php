<?php

namespace Tests\Feature;

use App\Models\Autor;
use App\Models\Catalogos\FormatoLibro;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\Proveedor;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CatalogosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::where('email', 'admin@book.test')->firstOrFail();
    }

    private function activo(): int
    {
        return Categoria::firstOrFail()->estadoRegistroId;
    }

    /** Datos válidos de cada catálogo, el campo que se cambia y su modelo. */
    private function casos(): array
    {
        return [
            'categorias' => [Categoria::class, ['codigo' => 'NUE', 'nombre' => 'Cocina', 'estadoRegistroId' => $this->activo()], 'nombre'],
            'autores' => [Autor::class, ['nombreCompleto' => 'Autora Nueva', 'nacionalidad' => 'Hondureña'], 'nombreCompleto'],
            'clientes' => [Cliente::class, ['nombreCompleto' => 'Cliente Nuevo', 'correo' => 'nuevo@correo.test', 'estadoRegistroId' => $this->activo()], 'nombreCompleto'],
            'proveedores' => [Proveedor::class, ['codigo' => 'PRV-NUE', 'razonSocial' => 'Editorial Nueva', 'rtn' => '08019999999999', 'estadoRegistroId' => $this->activo()], 'razonSocial'],
            'libros' => [Libro::class, [
                'isbn' => '978-99926-99-99-9', 'titulo' => 'Libro Nuevo', 'categoriaId' => Categoria::firstOrFail()->categoriaId,
                'formatoLibroId' => Libro::firstOrFail()->formatoLibroId, 'precioVenta' => '150.50', 'existenciasFisicas' => 4,
                'editorial' => 'Editorial de Prueba', 'anioPublicacion' => 2020, 'paginas' => 200,
                'autores' => [Autor::firstOrFail()->autorId],
            ], 'titulo'],
        ];
    }

    public function test_crud_web_de_cada_catalogo(): void
    {
        $this->actingAs($this->admin());

        foreach ($this->casos() as $ruta => [$modelo, $datos, $campo]) {
            $this->get("/{$ruta}")->assertOk()->assertSee('Limpiar');
            $this->get("/{$ruta}/create")->assertOk();
            $this->get("/{$ruta}?q=zzzzzz")->assertOk()->assertSee('No se encontraron registros');
            $this->post("/{$ruta}", [])->assertSessionHasErrors();

            $this->post("/{$ruta}", $datos)->assertSessionHasNoErrors()->assertRedirect();
            $nuevo = $modelo::orderByDesc((new $modelo)->getKeyName())->firstOrFail();
            $id = $nuevo->getKey();
            $this->get("/{$ruta}?q=".urlencode($datos[$campo]))->assertSee($datos[$campo]);
            $this->get("/{$ruta}/{$id}")->assertOk()->assertSee($datos[$campo]);
            $this->get("/{$ruta}/{$id}/edit")->assertOk();

            $this->put("/{$ruta}/{$id}", array_merge($datos, [$campo => 'Cambiado '.$ruta]))->assertSessionHasNoErrors();
            $this->assertSame('Cambiado '.$ruta, $nuevo->fresh()->{$campo});

            $this->delete("/{$ruta}/{$id}")->assertRedirect()->assertSessionHasNoErrors();
            $this->assertSoftDeleted($nuevo);
        }
    }

    public function test_crud_api_de_cada_catalogo(): void
    {
        Sanctum::actingAs($this->admin());

        foreach ($this->casos() as $ruta => [$modelo, $datos, $campo]) {
            $this->getJson("/api/{$ruta}?per_page=10")->assertOk()->assertJsonStructure(['data', 'links', 'meta']);
            $this->postJson("/api/{$ruta}", [])->assertStatus(422);
            $this->postJson("/api/{$ruta}", $datos)->assertCreated()->assertJsonPath("data.{$campo}", $datos[$campo]);
            $id = $modelo::orderByDesc((new $modelo)->getKeyName())->firstOrFail()->getKey();

            $this->putJson("/api/{$ruta}/{$id}", array_merge($datos, [$campo => 'API '.$ruta]))->assertOk()->assertJsonPath("data.{$campo}", 'API '.$ruta);
            $this->getJson("/api/{$ruta}/{$id}")->assertOk();
            $this->deleteJson("/api/{$ruta}/{$id}")->assertNoContent();
            $this->getJson("/api/{$ruta}/{$id}")->assertNotFound();
        }
    }

    public function test_solo_las_operaciones_a_medias_impiden_retirar(): void
    {
        Sanctum::actingAs($this->admin());
        $abiertos = fn ($q) => $q->whereIn('codigo', ['PENDIENTE', 'CONFIRMADA']);
        $borrador = fn ($q) => $q->where('codigo', 'BORRADOR');

        foreach ([
            'libros/'.Libro::whereHas('reposiciones.estado', $borrador)->firstOrFail()->libroId,
            'proveedores/'.Proveedor::whereHas('reposiciones.estado', $borrador)->firstOrFail()->proveedorId,
            'clientes/'.Cliente::whereHas('ordenes.estado', $abiertos)->firstOrFail()->clienteId,
        ] as $ruta) {
            $this->deleteJson("/api/{$ruta}")->assertStatus(422)->assertJsonValidationErrors('estado');
        }
    }

    public function test_categorias_y_autores_con_libros_se_retiran_y_el_libro_conserva_el_nombre(): void
    {
        $this->actingAs($this->admin());
        $libro = Libro::with(['categoria', 'autores'])->firstOrFail();
        $autor = $libro->autores->first();

        $this->delete("/categorias/{$libro->categoriaId}")->assertSessionHasNoErrors();
        $this->delete("/autores/{$autor->autorId}")->assertSessionHasNoErrors();

        $libro->refresh()->load(['categoria', 'autores']);
        $this->assertSame($libro->categoriaId, $libro->categoria->categoriaId);
        $this->assertTrue($libro->autores->contains('autorId', $autor->autorId));
        $this->get("/libros/{$libro->libroId}")->assertOk()->assertSee($autor->nombreCompleto);
        $this->get("/libros/{$libro->libroId}/edit")->assertOk()->assertSee($libro->categoria->nombre);
        foreach (['/libros', '/categorias', '/autores', '/clientes', '/proveedores', '/etiquetas'] as $ruta) {
            $this->get($ruta)->assertOk();
        }
    }

    public function test_filtros_pdf_y_existencias_de_libros(): void
    {
        $this->actingAs($this->admin());
        $datos = $this->casos()['libros'][1];

        $this->post('/libros', $datos + ['archivo' => UploadedFile::fake()->create('obra.pdf', 100, 'application/pdf')])
            ->assertSessionHasNoErrors();
        $libro = Libro::where('isbn', '9789992699999')->firstOrFail();
        if ($libro->formato->permiteDigital) {
            Storage::disk('local')->assertExists($libro->rutaArchivoDigital);
        }

        $existencias = $libro->existenciasFisicas;
        $this->put("/libros/{$libro->libroId}", ['existenciasFisicas' => 999] + $datos)->assertSessionHasNoErrors();
        $this->assertSame($existencias, $libro->fresh()->existenciasFisicas);

        $this->post('/libros', $datos)->assertSessionHasErrors('isbn');
        $this->get('/libros?disponibilidad=AGOTADO&per_page=50')->assertOk()->assertSee('Agotado');
        $this->get('/categorias?estado=NOEXISTE')->assertSessionHasErrors('estado');
    }

    public function test_los_catalogos_son_solo_para_el_personal(): void
    {
        $this->get('/libros')->assertRedirect('/login');
        $cliente = User::factory()->cliente()->create();
        $this->actingAs($cliente)->get('/proveedores')->assertForbidden();
        Sanctum::actingAs($cliente);
        $this->getJson('/api/clientes')->assertForbidden();
    }

    public function test_el_alta_de_libros_pide_datos_segun_el_formato(): void
    {
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $base = Arr::except($this->casos()['libros'][1], ['existenciasFisicas', 'formatoLibroId', 'archivo']);
        $fisico = $base + ['formatoLibroId' => FormatoLibro::idDe('FISICO')];
        $digital = ['formatoLibroId' => FormatoLibro::idDe('DIGITAL')] + $base;

        $this->post('/libros', Arr::except($fisico, ['editorial', 'anioPublicacion', 'paginas']))->assertSessionHasErrors(['editorial', 'anioPublicacion', 'paginas']);
        $this->post('/libros', $fisico)->assertSessionHasErrors('existenciasFisicas')->assertSessionDoesntHaveErrors('archivo');
        $this->post('/libros', $digital)->assertSessionHasErrors('archivo')->assertSessionDoesntHaveErrors('existenciasFisicas');
        $this->post('/libros', $digital + ['archivo' => UploadedFile::fake()->create('obra.pdf', 100, 'application/pdf')])->assertSessionHasNoErrors();
        $this->assertNotNull(Libro::where('titulo', $base['titulo'])->firstOrFail()->rutaArchivoDigital);
    }

    public function test_limite_del_pdf_y_portada_del_libro(): void
    {
        Storage::fake('local');
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $datos = ['formatoLibroId' => FormatoLibro::idDe('DIGITAL')] + Arr::except($this->casos()['libros'][1], ['existenciasFisicas']);
        $pdf = fn (int $kb) => UploadedFile::fake()->create('obra.pdf', $kb, 'application/pdf');

        $this->post('/libros', $datos + ['archivo' => $pdf(716801)])->assertSessionHasErrors('archivo');
        $this->post('/libros', $datos + ['archivo' => $pdf(716800), 'portada' => UploadedFile::fake()->image('tapa.jpg', 300, 450)])->assertSessionHasNoErrors();
        $libro = Libro::where('titulo', $datos['titulo'])->firstOrFail();
        Storage::disk('local')->assertExists($libro->rutaPortada);

        auth()->logout();
        $this->get("/portadas/{$libro->libroId}")->assertOk();
        $this->get('/portadas/999999')->assertNotFound();
    }
}
