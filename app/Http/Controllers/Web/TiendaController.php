<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tienda\CatalogoRequest;
use App\Models\Categoria;
use App\Models\Libro;
use App\Services\ComprasDigitales;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

/** Catálogo público: se ve sin iniciar sesión. */
class TiendaController extends Controller
{
    public function __construct(private ComprasDigitales $digitales) {}

    public function index(CatalogoRequest $request): View
    {
        $filtros = $request->validated();
        [$columna, $sentido] = match ($filtros['orden'] ?? null) {
            'menor' => ['precioVenta', 'asc'],
            'mayor' => ['precioVenta', 'desc'],
            default => ['titulo', 'asc'],
        };

        $libros = Libro::query()
            ->with(['formato', 'categoria', 'autores'])
            ->when($filtros['q'] ?? null, fn (Builder $q, string $texto) => $q->where(fn (Builder $w) => $w
                ->where('titulo', 'like', "%{$texto}%")
                ->orWhere('isbn', 'like', "%{$texto}%")
                ->orWhereHas('autores', fn (Builder $a) => $a->where('nombreCompleto', 'like', "%{$texto}%"))))
            ->when($filtros['categoria'] ?? null, fn (Builder $q, $id) => $q->where('categoriaId', $id))
            // Disponible: digital, o físico con existencias.
            ->when($filtros['disponibles'] ?? false, fn (Builder $q) => $q->where(fn (Builder $w) => $w
                ->where('existenciasFisicas', '>', 0)
                ->orWhereHas('formato', fn (Builder $f) => $f->where('permiteDigital', true))))
            ->orderBy($columna, $sentido)->orderBy('libroId')
            ->paginate((int) ($filtros['per_page'] ?? 15))
            ->appends(array_filter(array_diff_key($filtros, ['page' => null]), fn ($v) => $v !== null && $v !== ''));

        // Insignia «Nuevo»: como máximo los cuatro últimos agregados en el mes.
        $nuevos = Libro::where('fechaCreacion', '>=', now()->subDays(30))
            ->orderByDesc('libroId')->limit(4)->pluck('libroId')->all();

        if ($request->ajax()) {
            return view('tienda._lista', compact('libros', 'nuevos') + ['digitales' => $this->digitales->de($request->user())]);
        }

        return view('tienda.index', [
            'libros' => $libros,
            'nuevos' => $nuevos,
            'digitales' => $this->digitales->de($request->user()),
            'filtros' => $filtros,
            'categorias' => Categoria::whereHas('libros')->orderBy('nombre')->get(['categoriaId', 'nombre']),
            'ordenes' => CatalogoRequest::ORDENES,
            'porPagina' => CatalogoRequest::POR_PAGINA,
        ]);
    }

    public function show(int $libro): View
    {
        return view('tienda.show', [
            'libro' => Libro::with(['formato', 'categoria', 'autores'])->findOrFail($libro),
            'digitales' => $this->digitales->de(auth()->user()),
        ]);
    }
}
