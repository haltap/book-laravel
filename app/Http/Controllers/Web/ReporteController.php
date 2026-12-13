<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Queries\SeguimientoQuery;
use App\Services\ReporteVentas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Reportes y analítica del administrador (la ruta ya exige rol ADMIN). */
class ReporteController extends Controller
{
    /** Tipos de PDF: título del documento y secciones que lo componen (vistas reportes/pdf/_*.blade.php). */
    public const PDF = [
        'ventas' => ['titulo' => 'Reporte de ventas e ingresos', 'descripcion' => 'Ingresos por período, físico frente a digital, facturas y evolución mensual.', 'secciones' => ['ventas']],
        'libros' => ['titulo' => 'Libros y géneros más vendidos', 'descripcion' => 'Ranking de títulos y categorías con unidades e ingresos.', 'secciones' => ['libros']],
        'autores' => ['titulo' => 'Autores más vendidos y más leídos', 'descripcion' => 'Ventas por autor y avance de lectura digital.', 'secciones' => ['autores']],
        'inventario' => ['titulo' => 'Inventario, agotados y lista de deseados', 'descripcion' => 'Stock actual, agotados y la demanda para guiar compras a proveedores.', 'secciones' => ['inventario']],
        'ejecutivo' => ['titulo' => 'Reporte ejecutivo completo', 'descripcion' => 'Los cuatro bloques anteriores consolidados en un solo documento.', 'secciones' => ['ventas', 'libros', 'autores', 'inventario']],
    ];

    public function index(Request $request, ReporteVentas $reportes): View|StreamedResponse
    {
        [$errores, $filtros] = $this->filtros($request);
        $datos = $reportes->generar($filtros);

        if ($request->query('exportar') === 'csv' && ! $errores) {
            return $this->csv($datos);
        }

        return view('reportes.index', [
            'datos' => $datos,
            'errores' => $errores,
            'formatos' => ReporteVentas::FORMATOS,
            'categorias' => Categoria::orderBy('nombre')->pluck('nombre', 'categoriaId'),
            'pdfs' => self::PDF,
        ]);
    }

    /**
     * Valida los filtros (los mismos que la pantalla) y devuelve [errores, filtros válidos].
     *
     * @return array{0: list<string>, 1: array<string, mixed>}
     */
    private function filtros(Request $request): array
    {
        // Si las fechas vienen invertidas se intercambian: el rango que se quiso decir.
        $consulta = $request->query();
        $d = strtotime((string) ($consulta['desde'] ?? ''));
        $h = strtotime((string) ($consulta['hasta'] ?? ''));
        if ($d && $h && $d > $h) {
            [$consulta['desde'], $consulta['hasta']] = [$consulta['hasta'], $consulta['desde']];
        }
        $validador = Validator::make($consulta, [
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
            'formato' => ['nullable', 'in:'.implode(',', array_keys(ReporteVentas::FORMATOS))],
            'categoria' => ['nullable', 'integer', 'exists:categorias,categoriaId'],
        ], ['hasta.after_or_equal' => 'La fecha final no puede ser anterior a la inicial.']);

        return $validador->fails() ? [$validador->errors()->all(), []] : [[], $validador->validated()];
    }

    /** Descarga un reporte en PDF con encabezado institucional, filtros aplicados y numeración de páginas. */
    public function pdf(Request $request, ReporteVentas $reportes, SeguimientoQuery $seguimientos, string $tipo): Response|RedirectResponse
    {
        abort_unless(isset(self::PDF[$tipo]), 404);
        [$errores, $filtros] = $this->filtros($request);
        if ($errores) {
            return redirect()->route('reportes.index', $request->query());
        }

        $datos = $reportes->generar($filtros);
        $documento = self::PDF[$tipo];
        $pdf = Pdf::loadView('reportes.pdf.documento', [
            'titulo' => $documento['titulo'],
            'secciones' => $documento['secciones'],
            'datos' => $datos,
            'espera' => $seguimientos->rankingEspera(15),
            'formatos' => ReporteVentas::FORMATOS,
            'categoria' => $datos['filtros']['categoria'] ? Categoria::find($datos['filtros']['categoria'])?->nombre : null,
            'usuario' => $request->user()->name,
            'generado' => now(),
        ])->setPaper('letter');

        // Numeración «Página X de Y» y pie con el nombre del documento (se dibuja tras componer las páginas).
        $pdf->render();
        $dompdf = $pdf->getDomPDF();
        $canvas = $dompdf->getCanvas();
        $fuente = $dompdf->getFontMetrics()->getFont('DejaVu Sans');
        $canvas->page_text(40, $canvas->get_height() - 38, 'B.O.O.K. · '.$documento['titulo'], $fuente, 7.5, [0.42, 0.42, 0.37]);
        $canvas->page_text($canvas->get_width() - 120, $canvas->get_height() - 38, 'Página {PAGE_NUM} de {PAGE_COUNT}', $fuente, 7.5, [0.42, 0.42, 0.37]);

        return $pdf->download('reporte-'.$tipo.'-'.now()->format('Ymd').'.pdf');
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
