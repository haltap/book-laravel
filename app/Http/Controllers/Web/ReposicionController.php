<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListadoRequest;
use App\Http\Requests\Reposicion\GuardarReposicionRequest;
use App\Http\Requests\Reposicion\IndexReposicionRequest;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\EstadoReposicion;
use App\Models\Libro;
use App\Models\Proveedor;
use App\Models\ReposicionInventario;
use App\Queries\ReposicionQuery;
use App\Services\ReposicionService;
use App\Support\Listado;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Pantallas Blade de reposición de inventario. */
class ReposicionController extends Controller
{
    public function __construct(private ReposicionService $servicio) {}

    public function index(IndexReposicionRequest $request, ReposicionQuery $consulta): View
    {
        $entradas = $consulta->paginar($request->validated());

        if ($request->ajax()) {
            return view('reposiciones._tabla', compact('entradas'));
        }

        return view('reposiciones.index', [
            'entradas' => $entradas,
            'filtros' => $request->validated(),
            'estados' => EstadoReposicion::activos()->orderBy('estadoReposicionId')->get(),
            'proveedores' => Proveedor::orderBy('razonSocial')->get(['proveedorId', 'razonSocial']),
            'porPagina' => ListadoRequest::POR_PAGINA,
        ]);
    }

    public function create(): View
    {
        return view('reposiciones.form', ['entrada' => new ReposicionInventario(['fechaRecepcion' => now(), 'libroId' => request()->integer('libro') ?: null]), ...$this->opciones()]);
    }

    public function store(GuardarReposicionRequest $request): RedirectResponse
    {
        $entrada = $this->servicio->crear($request->validated());

        return redirect()->route('reposiciones.show', $entrada->reposicionInventarioId)
            ->with('status', "Entrada {$entrada->numeroEntrada} guardada como borrador.");
    }

    public function show(int $reposicion): View
    {
        return view('reposiciones.show', [
            'entrada' => ReposicionInventario::with(['proveedor', 'libro', 'estado'])->findOrFail($reposicion),
        ]);
    }

    public function edit(int $reposicion): View|RedirectResponse
    {
        $entrada = ReposicionInventario::with('estado')->findOrFail($reposicion);
        if ($entrada->estado->codigo !== EstadoReposicion::BORRADOR) {
            return redirect()->route('reposiciones.show', $entrada->reposicionInventarioId)
                ->withErrors(['estado' => 'Solo se edita una entrada en borrador.']);
        }

        return view('reposiciones.form', ['entrada' => $entrada, ...$this->opciones()]);
    }

    public function update(GuardarReposicionRequest $request, int $reposicion): RedirectResponse
    {
        $entrada = $this->servicio->actualizar($reposicion, $request->validated());

        return redirect()->route('reposiciones.show', $entrada->reposicionInventarioId)
            ->with('status', "Entrada {$entrada->numeroEntrada} actualizada.");
    }

    public function confirmar(int $reposicion): RedirectResponse
    {
        [$entrada, $avisados] = $this->servicio->confirmar($reposicion);
        $mensaje = "Entrada {$entrada->numeroEntrada} confirmada: «{$entrada->libro->titulo}» ahora tiene {$entrada->libro->existenciasFisicas} ".($entrada->libro->existenciasFisicas === 1 ? 'ejemplar.' : 'ejemplares.');
        if ($avisados > 0) {
            $mensaje .= " Se avisó por correo a {$avisados} ".($avisados === 1 ? 'cliente' : 'clientes').' en lista de espera.';
        }

        return redirect()->route('reposiciones.show', $entrada->reposicionInventarioId)->with('status', $mensaje);
    }

    public function anular(int $reposicion): RedirectResponse
    {
        $entrada = $this->servicio->anular($reposicion);

        return redirect()->route('reposiciones.show', $entrada->reposicionInventarioId)
            ->with('status', "Entrada {$entrada->numeroEntrada} anulada.");
    }

    public function destroy(int $reposicion): RedirectResponse
    {
        $numero = ReposicionInventario::findOrFail($reposicion)->numeroEntrada;
        $this->servicio->eliminar($reposicion);

        return redirect()->to(Listado::primeraPagina('reposiciones'))->with('status', "Entrada {$numero} eliminada.");
    }

    /** @return array<string, mixed> */
    private function opciones(): array
    {
        return [
            'proveedores' => Proveedor::where('estadoRegistroId', EstadoRegistro::idDe(EstadoRegistro::ACTIVO))
                ->orderBy('razonSocial')->get(['proveedorId', 'codigo', 'razonSocial']),
            // Solo libros con formato físico o híbrido.
            'libros' => Libro::whereHas('formato', fn ($q) => $q->where('permiteFisico', true))
                ->orderBy('titulo')->with('formato')->get(['libroId', 'titulo', 'isbn', 'formatoLibroId', 'existenciasFisicas']),
        ];
    }
}
