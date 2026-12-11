<?php

namespace App\Http\Controllers\Web;

use App\Catalogos\Catalogo;
use App\Http\Controllers\Controller;
use App\Services\CatalogoService;
use App\Support\Listado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Pantallas de los catálogos; la ruta indica cuál (parámetro «catalogo»). */
class CatalogoController extends Controller
{
    public function __construct(private CatalogoService $servicio) {}

    public function index(Request $request): View
    {
        $catalogo = $this->catalogo($request);
        [$registros, $filtros] = $this->servicio->listar($catalogo, $request);
        $vista = compact('catalogo', 'registros', 'filtros');

        return $request->ajax() ? view('catalogos._tabla', $vista) : view('catalogos.index', $vista);
    }

    public function create(Request $request): View
    {
        return view('catalogos.form', ['catalogo' => $this->catalogo($request), 'registro' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $catalogo = $this->catalogo($request);
        $registro = $this->servicio->guardar($catalogo, null, $request);

        return redirect()->route("{$catalogo->clave()}.show", $registro->getKey())
            ->with('status', "Se creó «{$catalogo->nombre($registro)}».");
    }

    public function show(Request $request): View
    {
        $catalogo = $this->catalogo($request);

        return view('catalogos.show', ['catalogo' => $catalogo, 'registro' => $this->registro($catalogo, $request)]);
    }

    public function edit(Request $request): View
    {
        $catalogo = $this->catalogo($request);

        return view('catalogos.form', ['catalogo' => $catalogo, 'registro' => $this->registro($catalogo, $request)]);
    }

    public function update(Request $request): RedirectResponse
    {
        $catalogo = $this->catalogo($request);
        $registro = $this->servicio->guardar($catalogo, $this->registro($catalogo, $request), $request);

        return redirect()->route("{$catalogo->clave()}.show", $registro->getKey())->with('status', 'Cambios guardados.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $catalogo = $this->catalogo($request);
        $registro = $this->registro($catalogo, $request);
        $catalogo->eliminar($registro);

        return redirect(Listado::primeraPagina($catalogo->clave()))
            ->with('status', "Se eliminó «{$catalogo->nombre($registro)}».");
    }

    private function catalogo(Request $request): Catalogo
    {
        return Catalogo::de($request->route('catalogo'));
    }

    private function registro(Catalogo $catalogo, Request $request)
    {
        return $catalogo->consulta()->findOrFail($request->route('id'));
    }
}
