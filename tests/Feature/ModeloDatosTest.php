<?php

namespace Tests\Feature;

use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\FormatoLibro;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\Proveedor;
use App\Models\SecuenciaDocumento;
use App\Models\User;
use App\Services\NumeracionService;
use Database\Seeders\UsuarioDemoSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ModeloDatosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(); // DatabaseSeeder: catálogos, usuario demo y datos maestros.
    }

    public function test_los_seeders_cargan_catalogos_y_datos_de_demostracion(): void
    {
        $this->assertSame(6, EstadoOrden::count());
        $this->assertSame(3, FormatoLibro::count());
        $this->assertSame(6, SecuenciaDocumento::count());
        $this->assertSame(8, Categoria::count());
        $this->assertSame(30, Libro::count());
        $this->assertSame(26, Cliente::count()); // 25 de datos maestros y el de la tienda
        $this->assertSame(6, Proveedor::count());
        $this->assertTrue(User::where('email', UsuarioDemoSeeder::CORREO)->exists());
    }

    public function test_los_datos_de_demostracion_registran_al_usuario_creador(): void
    {
        $admin = User::where('email', UsuarioDemoSeeder::CORREO)->firstOrFail();

        $this->assertSame(0, Libro::where('creadoPor', '<>', $admin->id)->count());
        $this->assertSame(0, Cliente::where('creadoPor', '<>', $admin->id)->count());
    }

    public function test_relaciones_y_disponibilidad_de_libros(): void
    {
        $libro = Libro::with(['categoria', 'formato', 'autores'])->where('titulo', 'Laravel paso a paso')->firstOrFail();

        $this->assertSame('Tecnología', $libro->categoria->nombre);
        $this->assertSame(['Lucía Mejía Paz', 'Carlos Turcios Reyes'], $libro->autores->pluck('nombreCompleto')->all());
        $this->assertSame(Libro::AGOTADO, $libro->disponibilidad, 'Híbrido sin existencias');

        $digital = Libro::with('formato')->where('titulo', 'Bases de datos con MySQL')->firstOrFail();
        $this->assertSame(Libro::DISPONIBLE, $digital->disponibilidad, 'Los digitales no se agotan');
    }

    public function test_los_codigos_de_cliente_son_correlativos(): void
    {
        $this->assertSame('CLI-000001', Cliente::orderBy('clienteId')->first()->codigo);
        $this->assertSame('CLI-000026', Cliente::orderByDesc('clienteId')->first()->codigo);

        $siguiente = DB::transaction(fn () => app(NumeracionService::class)->siguiente(SecuenciaDocumento::CLIENTES));
        $this->assertSame('CLI-000027', $siguiente);
    }

    public function test_el_isbn_es_unico(): void
    {
        Auth::setUser(User::firstOrFail());
        $existente = Libro::firstOrFail();

        $this->expectException(QueryException::class);
        Libro::create([
            'isbn' => $existente->isbn,
            'titulo' => 'Duplicado',
            'categoriaId' => $existente->categoriaId,
            'formatoLibroId' => $existente->formatoLibroId,
            'precioVenta' => 100,
        ]);
    }

    public function test_no_se_puede_borrar_fisicamente_una_categoria_con_libros(): void
    {
        $categoria = Categoria::has('libros')->firstOrFail();

        $this->expectException(QueryException::class);
        DB::table('categorias')->where('categoriaId', $categoria->categoriaId)->delete();
    }
}
