<?php

namespace App\Support;

use App\Models\Autor;
use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\EstadoReposicion;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\DetalleOrdenVenta;
use App\Models\Etiqueta;
use App\Models\Factura;
use App\Models\Libro;
use App\Models\LicenciaLectura;
use App\Models\Proveedor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Datos de presentación de la ficha de un registro de catálogo: cabecera, cifras y actividad.
 * Solo lee; las reglas de cada catálogo siguen en App\Catalogos.
 */
final class FichaCatalogo
{
    public function __construct(private readonly Model $registro) {}

    public static function de(Model $registro): self
    {
        return new self($registro);
    }

    public static function iniciales(string $nombre): string
    {
        return collect(preg_split('/\s+/u', trim($nombre)))
            ->filter(fn (string $p) => preg_match('/^[\pL\pN]/u', $p) === 1)
            ->take(2)->map(fn (string $p) => mb_strtoupper(mb_substr($p, 0, 1)))->join('') ?: '·';
    }

    public static function lempiras(float|int|string|null $monto): string
    {
        return 'L '.number_format((float) $monto, 2);
    }

    /** Código que identifica al registro (se muestra en tipografía monoespaciada). */
    public function codigo(): ?string
    {
        $r = $this->registro;

        return match (true) {
            $r instanceof Libro => $r->isbn,
            $r instanceof Cliente, $r instanceof Proveedor, $r instanceof Categoria => $r->codigo,
            default => null,
        };
    }

    /** @return array{texto: string, tono: string}|null */
    public function estado(): ?array
    {
        $r = $this->registro;
        if ($r instanceof Cliente || $r instanceof Proveedor || $r instanceof Categoria) {
            $activo = (int) $r->estadoRegistroId === EstadoRegistro::idDe(EstadoRegistro::ACTIVO);

            return ['texto' => $activo ? 'Activo' : 'Inactivo', 'tono' => $activo ? 'ok' : 'neutro'];
        }
        if ($r instanceof Autor) {
            return ['texto' => $r->activo ? 'Activo' : 'Inactivo', 'tono' => $r->activo ? 'ok' : 'neutro'];
        }
        if ($r instanceof Libro) {
            $agotado = $r->disponibilidad === Libro::AGOTADO;

            return ['texto' => $agotado ? 'Agotado' : 'Disponible', 'tono' => $agotado ? 'mal' : 'ok'];
        }

        return null;
    }

    /** Atajos del menú «Más acciones». @return array<int, array{texto: string, url: string, icono: string}> */
    public function acciones(): array
    {
        $r = $this->registro;
        $accion = fn (string $texto, string $url, string $icono) => compact('texto', 'url', 'icono');

        return array_values(array_filter(match (true) {
            $r instanceof Cliente => [
                $accion('Crear orden', route('ordenes.create', ['cliente' => $r->getKey()]), 'shopping-bag'),
                $accion('Enviar correo', 'mailto:'.$r->correo, 'envelope'),
            ],
            $r instanceof Proveedor => [
                $accion('Registrar entrada', route('reposiciones.create', ['proveedor' => $r->getKey()]), 'truck'),
                $r->correo ? $accion('Enviar correo', 'mailto:'.$r->correo, 'envelope') : null,
            ],
            $r instanceof Libro => [
                $accion('Ver en la tienda', route('tienda.show', $r->getKey()), 'building-storefront'),
                $r->formato->permiteFisico ? $accion('Registrar entrada', route('reposiciones.create', ['libro' => $r->getKey()]), 'truck') : null,
            ],
            $r instanceof Categoria => [
                $accion('Ver en la tienda', route('tienda.index', ['categoria' => $r->getKey()]), 'building-storefront'),
                $accion('Agregar libro', route('libros.create'), 'plus'),
            ],
            default => [$accion('Agregar libro', route('libros.create'), 'plus')],
        }));
    }

    /** @return array<int, array{0: string, 1: int|string, 2: string, 3: string}> rótulo, valor, icono y contexto */
    public function cifras(): array
    {
        $r = $this->registro;

        return match (true) {
            $r instanceof Cliente => $this->deCliente($r),
            $r instanceof Proveedor => $this->deProveedor($r),
            $r instanceof Libro => $this->deLibro($r),
            $r instanceof Categoria, $r instanceof Autor, $r instanceof Etiqueta => $this->deColeccion($r),
            default => [],
        };
    }

    /**
     * Panel lateral: historial o relaciones del registro.
     *
     * @return array{titulo: string, vacio: string, icono: string, items: array<int, array<string, mixed>>, todos: ?array{texto: string, url: string}}|null
     */
    public function actividad(): ?array
    {
        $r = $this->registro;

        if ($r instanceof Cliente) {
            return $this->panel('Últimos pedidos', 'Todavía no ha hecho pedidos.', 'shopping-bag',
                $r->ordenes()->with('estado')->orderByDesc('ordenVentaId')->limit(6)->get()->map(fn ($o) => [
                    'texto' => $o->numeroOrden, 'codigo' => true, 'url' => route('ordenes.show', $o->getKey()),
                    'fecha' => $o->fechaOrden, 'monto' => self::lempiras($o->montoTotal), 'estado' => $this->estadoOrden($o->estado),
                ])->all(),
                ['texto' => 'Ver todos los pedidos', 'url' => route('ordenes.index', ['q' => $r->nombreCompleto])]);
        }
        if ($r instanceof Proveedor) {
            return $this->panel('Últimas entradas de inventario', 'Todavía no hay reposiciones de este proveedor.', 'truck',
                $r->reposiciones()->with(['libro', 'estado'])->orderByDesc('reposicionInventarioId')->limit(6)->get()->map(fn ($e) => [
                    'texto' => $e->libro?->titulo ?? '—', 'detalle' => $e->numeroEntrada.' · '.$e->cantidadRecibida.' uds.',
                    'url' => route('reposiciones.show', $e->getKey()), 'fecha' => $e->fechaRecepcion, 'monto' => self::lempiras($e->costoTotal),
                    'estado' => ['texto' => $e->estado?->nombre ?? '—', 'tono' => match ($e->estado?->codigo) {
                        EstadoReposicion::CONFIRMADA => 'ok', EstadoReposicion::BORRADOR => 'aviso', default => 'mal',
                    }],
                ])->all(),
                ['texto' => 'Ver todas las entradas', 'url' => route('reposiciones.index', ['proveedor' => $r->getKey()])]);
        }
        if ($r instanceof Libro) {
            return $this->panel('Últimos pedidos', 'Nadie lo ha pedido todavía.', 'shopping-bag',
                DetalleOrdenVenta::with(['orden.estado', 'orden.cliente'])->where('libroId', $r->getKey())
                    ->whereHas('orden')->orderByDesc('ordenVentaId')->limit(6)->get()->map(fn ($d) => [
                        'texto' => $d->orden->numeroOrden, 'codigo' => true, 'detalle' => $d->orden->cliente?->nombreCompleto,
                        'url' => route('ordenes.show', $d->ordenVentaId), 'fecha' => $d->orden->fechaOrden,
                        'monto' => self::lempiras($d->subtotalLinea), 'estado' => $this->estadoOrden($d->orden->estado),
                    ])->all(),
                ['texto' => 'Ver todos sus pedidos', 'url' => route('ordenes.index', ['q' => $r->titulo])]);
        }
        if ($r instanceof Categoria || $r instanceof Autor) {
            $libros = $r->libros()->with('formato')->orderBy('titulo')->limit(8)->get();

            return $this->panel($r instanceof Autor ? 'Libros del autor' : 'Libros de esta categoría', 'Todavía no tiene libros.', 'book-open',
                $libros->map(fn (Libro $l) => [
                    'texto' => $l->titulo, 'detalle' => Str::ucfirst($l->textoExistencias), 'url' => route('libros.show', $l->libroId),
                    'monto' => self::lempiras($l->precioVenta),
                ])->all(),
                ['texto' => 'Ver todos los libros', 'url' => route('libros.index', $r instanceof Autor ? ['q' => $r->nombreCompleto] : ['categoria' => $r->getKey()])]);
        }

        return null;
    }

    private function deCliente(Cliente $c): array
    {
        $ultima = $c->ordenes()->max('fechaOrden');
        $pagadas = Factura::whereHas('orden', fn ($q) => $q->where('clienteId', $c->getKey()))
            ->whereHas('estado', fn ($q) => $q->where('codigo', EstadoFactura::PAGADA));
        $total = (float) (clone $pagadas)->sum('total');
        $facturas = $pagadas->count();
        $empezados = $c->licencias()->where('porcentajeAvance', '>', 0)->count();
        $espera = $c->seguimientos()->whereHas('tipo', fn ($q) => $q->where('codigo', TipoSeguimiento::EN_ESPERA))->count();

        return [
            ['Pedidos', $c->ordenes()->count(), 'shopping-bag', $ultima ? 'Último '.$this->hace($ultima) : 'Sin pedidos todavía'],
            ['Libros digitales', $c->licencias()->count(), 'device-tablet', $this->plural($empezados, 'empezado', 'empezados')],
            ['Total pagado', self::lempiras($total), 'banknotes', $facturas ? 'Ticket promedio: '.self::lempiras($total / $facturas) : 'Sin facturas pagadas'],
            ['Guardados', $c->seguimientos()->count(), 'heart', $espera.' en lista de deseados'],
        ];
    }

    private function deProveedor(Proveedor $p): array
    {
        $confirmadas = $p->reposiciones()->whereHas('estado', fn ($q) => $q->where('codigo', EstadoReposicion::CONFIRMADA));
        $invertido = (float) (clone $confirmadas)->sum('costoTotal');
        $cuantas = (clone $confirmadas)->count();
        $ultima = $p->reposiciones()->max('fechaRecepcion');

        return [
            ['Entradas', $p->reposiciones()->count(), 'truck', $ultima ? 'Última '.$this->hace($ultima) : 'Sin entradas todavía'],
            ['Unidades recibidas', (int) (clone $confirmadas)->sum('cantidadRecibida'), 'cube', $this->plural($cuantas, 'entrada confirmada', 'entradas confirmadas')],
            ['Invertido', self::lempiras($invertido), 'banknotes', $cuantas ? 'Promedio por entrada: '.self::lempiras($invertido / $cuantas) : 'Nada confirmado'],
        ];
    }

    private function deLibro(Libro $l): array
    {
        $lineas = DetalleOrdenVenta::where('libroId', $l->getKey())->whereHas('orden.estado', fn ($q) => $q->where('codigo', '!=', EstadoOrden::CANCELADA));
        $lectores = LicenciaLectura::where('libroId', $l->getKey());
        $ultima = $l->reposiciones()->max('fechaRecepcion');
        $espera = $l->seguimientos()->whereHas('tipo', fn ($q) => $q->where('codigo', TipoSeguimiento::EN_ESPERA))->count();

        $cifras = [
            ['Unidades pedidas', (int) (clone $lineas)->sum('cantidad'), 'shopping-bag', self::lempiras($lineas->sum('subtotalLinea')).' en pedidos'],
        ];
        // Los lectores solo existen en la edición digital; las entradas y la espera, en la impresa.
        if ($l->formato->permiteDigital) {
            $cifras[] = ['Lectores digitales', (clone $lectores)->count(), 'device-tablet', $this->plural($lectores->where('porcentajeAvance', '>=', 100)->count(), 'lo terminó', 'lo terminaron')];
        }
        if ($l->formato->permiteFisico) {
            $cifras[] = ['Entradas', $l->reposiciones()->count(), 'truck', $ultima ? 'Última '.$this->hace($ultima) : 'Sin reposiciones'];
        }
        $cifras[] = ['Guardados', $l->seguimientos()->count(), 'heart', $l->formato->permiteFisico ? $espera.' en lista de deseados' : 'Marcado como favorito'];

        return $cifras;
    }

    private function deColeccion(Categoria|Autor|Etiqueta $r): array
    {
        $libros = $r->libros()->with('formato')->get();
        $digitales = $libros->filter(fn (Libro $l) => $l->formato->permiteDigital)->count();
        $agotados = $libros->filter(fn (Libro $l) => $l->disponibilidad === Libro::AGOTADO)->count();

        return [
            ['Libros', $libros->count(), 'book-open', $digitales.' con edición digital'],
            ['Ejemplares en existencia', (int) $libros->sum('existenciasFisicas'), 'cube', $this->plural($agotados, 'título agotado', 'títulos agotados')],
            ['Precio promedio', self::lempiras($libros->avg('precioVenta')), 'banknotes', $libros->isEmpty() ? 'Sin libros' : 'De '.self::lempiras($libros->min('precioVenta')).' a '.self::lempiras($libros->max('precioVenta'))],
        ];
    }

    private function estadoOrden(?EstadoOrden $estado): array
    {
        return ['texto' => $estado?->nombre ?? '—', 'tono' => match ($estado?->codigo) {
            EstadoOrden::CANCELADA => 'mal',
            EstadoOrden::PENDIENTE, EstadoOrden::CONFIRMADA => 'aviso',
            default => 'ok',
        }];
    }

    private function panel(string $titulo, string $vacio, string $icono, array $items, array $todos): array
    {
        return ['titulo' => $titulo, 'vacio' => $vacio, 'icono' => $icono, 'items' => $items, 'todos' => $items ? $todos : null];
    }

    private function hace(mixed $fecha): string
    {
        $dia = Carbon::parse($fecha)->startOfDay();

        return $dia->isToday() ? 'hoy' : $dia->locale('es')->diffForHumans(now()->startOfDay(), ['syntax' => Carbon::DIFF_RELATIVE_TO_NOW]);
    }

    private function plural(int $n, string $uno, string $varios): string
    {
        return $n.' '.($n === 1 ? $uno : $varios);
    }
}
