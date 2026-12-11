<?php

namespace Tests\Feature;

use App\Models\ModelBase;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Entidad mínima solo para probar la base (la tabla existe únicamente en la prueba). */
class EntidadDePrueba extends ModelBase
{
    protected $table = 'entidadesPrueba';

    protected $primaryKey = 'entidadPruebaId';

    protected $fillable = ['nombre'];
}

class ModelBaseAuditoriaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('entidadesPrueba', function (Blueprint $table) {
            $table->id('entidadPruebaId');
            $table->string('nombre');
            $table->integer('creadoPor');
            $table->integer('eliminadoPor')->nullable();
            $table->integer('actualizadoPor')->nullable();
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();
            $table->softDeletes('fechaEliminacion');
        });
    }

    public function test_registra_creador_editor_y_responsable_de_borrado_y_restauracion(): void
    {
        $usuarioA = User::factory()->create();
        $usuarioB = User::factory()->create();

        Auth::setUser($usuarioA);
        $entidad = EntidadDePrueba::create(['nombre' => 'Original']);
        $id = $entidad->entidadPruebaId;
        $this->assertSame($usuarioA->id, $entidad->creadoPor);
        $this->assertNull($entidad->actualizadoPor);
        $this->assertNotNull($entidad->fechaCreacion);

        Auth::setUser($usuarioB);
        $entidad->update(['nombre' => 'Editado']);
        $this->assertSame($usuarioB->id, $entidad->fresh()->actualizadoPor);

        Auth::setUser($usuarioA);
        DB::transaction(function () use ($id) {
            $this->assertTrue(EntidadDePrueba::lockForUpdate()->findOrFail($id)->delete());
        });
        $borrada = EntidadDePrueba::withTrashed()->findOrFail($id);
        $this->assertSame($usuarioA->id, $borrada->eliminadoPor);
        $this->assertNotNull($borrada->fechaEliminacion);
        $this->assertSame($usuarioB->id, $borrada->actualizadoPor, 'Borrar no cuenta como edición');
        $this->assertSame(0, EntidadDePrueba::count(), 'El listado activo excluye la fila');

        Auth::setUser($usuarioB);
        $this->assertTrue(EntidadDePrueba::onlyTrashed()->findOrFail($id)->restore());
        $restaurada = EntidadDePrueba::findOrFail($id);
        $this->assertNull($restaurada->eliminadoPor);
        $this->assertNull($restaurada->fechaEliminacion);
        $this->assertSame($usuarioB->id, $restaurada->actualizadoPor);
        $this->assertSame($usuarioA->id, $restaurada->creadoPor);
    }

    public function test_no_permite_escribir_sin_usuario_autenticado(): void
    {
        Auth::forgetGuards();

        $this->expectException(\LogicException::class);
        EntidadDePrueba::create(['nombre' => 'Sin actor']);
    }

    public function test_el_cliente_no_puede_fijar_el_creador(): void
    {
        $usuario = User::factory()->create();
        Auth::setUser($usuario);

        $entidad = EntidadDePrueba::create(['nombre' => 'X', 'creadoPor' => 999]);

        $this->assertSame($usuario->id, $entidad->creadoPor);
    }

    public function test_no_permite_borrado_fisico(): void
    {
        Auth::setUser(User::factory()->create());
        $entidad = EntidadDePrueba::create(['nombre' => 'X']);

        $this->expectException(\LogicException::class);
        $entidad->forceDelete();
    }
}
