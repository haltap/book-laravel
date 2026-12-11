<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Services\ReporteVentas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Reportes y analítica del administrador (la ruta ya exige rol ADMIN). */
class ReporteController extends Controller
{
    public function index(Request $request, ReporteVentas $reportes): View|StreamedResponse
    {
        $validador = Validator::make($request->query(), [
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
            'formato' => ['nullable', 'in:'.implode(',', array_keys(ReporteVentas::FORMATOS))],
            'categoria' => ['nullable', 'integer', 'exists:categorias,categoriaId'],
        ], ['hasta.after_or_equal' => 'La fecha final no puede ser anterior a la inicial.']);

        $errores = $validador->fails() ? $validador->errors()->all() : [];
        $datos = $reportes->generar($validador->fails() ? [] : $validador->validated());

        if ($request->query('exportar') === 'csv' && ! $errores) {
            return $this->csv($datos);
        }

        return view('reportes.index', [
            'datos' => $datos,
            'errores' => $errores,
            'formatos' => ReporteVentas::FORMATOS,
            'categorias' => Categoria::orderBy('nombre')->pluck('nombre', 'categoriaId'),
        ]);
    }

    /** Exporta meses, ranking de libros y categorías en CSV (UTF-8 con BOM para Excel). */
    private function csv(array $d): StreamedResponse
    {
        return response()->streamDownload(function () use ($d) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            fputcsv($f, ['Ventas por mes ('.$d['filtros']['desde'].' a '.$d['filtros']['hasta'].')']);
            fputcsv($f, ['Mes', 'Físico (L)', 'Digital (L)', 'Total (L)', 'Uds. físicas', 'Uds. digitales']);
            foreach ($d['meses'] as $m) {
                fputcsv($f, [$m['etiqueta'], $m['fisico'], $m['digital'], $m['total'], $m['unidadesFisico'], $m['unidadesDigital']]);
            }
            fputcsv($f, []);
            fputcsv($f, ['Libros más vendidos']);
            fputcsv($f, ['Título', 'Formato', 'Unidades', 'Ingresos (L)', 'Existencias']);
            foreach ($d['libros'] as $l) {
                fputcsv($f, [$l['titulo'], $l['formato'], $l['unidades'], $l['ingresos'], $l['existencias'] ?? 'n/a']);
            }
            fputcsv($f, []);
            fputcsv($f, ['Categorías']);
            fputcsv($f, ['Categoría', 'Unidades', 'Ingresos (L)']);
            foreach ($d['categorias'] as $c) {
                fputcsv($f, [$c['nombre'], $c['unidades'], $c['ingresos']]);
            }
            fclose($f);
        }, 'reporte-book-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
