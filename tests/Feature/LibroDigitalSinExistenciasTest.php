<?php

namespace Tests\Feature;

use App\Models\Catalogos\FormatoLibro;
use App\Models\Libro;
use App\Models\Proveedor;
use App\Models\ReposicionInventario;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibroDigitalSinExistenciasTest extends TestCase
{
    use RefreshDatabase;

    public function test_al_pasar_a_digital_pierde_las_existencias_y_no_se_puede_reponer(): void
    {
        $this->seed();
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());

        $libro = Libro::with(['formato', 'autores'])->get()
            ->first(fn (Libro $l) => $l->formato->codigo === 'FISICO' && $l->existenciasFisicas > 0 && $l->edicionVinculadaId === null);

        // Borrador de entrada creado mientras todavía era impreso.
        $this->post('/reposiciones', [
            'proveedorId' => Proveedor::firstOrFail()->proveedorId, 'numeroDocumentoProveedor' => 'DIG-1',
            'libroId' => $libro->libroId, 'cantidadRecibida' => 3, 'costoUnitario' => '10', 'fechaRecepcion' => now()->toDateString(),
        ])->assertSessionHasNoErrors();
        $entrada = ReposicionInventario::latest('reposicionInventarioId')->firstOrFail();

        $this->put('/libros/'.$libro->libroId, [
            'isbn' => $libro->isbn, 'titulo' => $libro->titulo, 'categoriaId' => $libro->categoriaId,
            'formatoLibroId' => FormatoLibro::where('codigo', 'DIGITAL')->value('formatoLibroId'),
            'precioVenta' => $libro->precioVenta, 'autores' => $libro->autores->modelKeys(),
            'saga' => $libro->saga, 'numeroTomo' => $libro->numeroTomo,
            'archivo' => \Illuminate\Http\UploadedFile::fake()->create('libro.pdf', 20, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $this->assertSame(0, $libro->fresh()->existenciasFisicas);
        $this->post("/reposiciones/{$entrada->reposicionInventarioId}/confirmar")->assertSessionHasErrors('libroId');
        $this->assertSame(0, $libro->fresh()->existenciasFisicas);
        $this->get('/libros/'.$libro->libroId)->assertOk()->assertDontSee('Existencias');
    }
}
