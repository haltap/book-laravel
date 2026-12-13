@extends('layouts.app')

@section('title', 'Inicio')

@php
    use App\Models\Catalogos\EstadoFactura;
    use App\Models\Catalogos\EstadoLicencia;
    use App\Models\Catalogos\EstadoOrden;
    use App\Models\Catalogos\EstadoReposicion;
    use App\Models\Catalogos\TipoSeguimiento;

    $con = fn (string $modelo, string $relacion, string $codigo) => $modelo::whereHas($relacion, fn ($q) => $q->where('codigo', $codigo))->count();
    // Cada acceso lleva su pendiente: así la cifra y el enlace van juntos y no se repiten.
    $modulos = [
        ['ordenes.index', 'Órdenes de venta', 'shopping-bag', $con(\App\Models\OrdenVenta::class, 'estado', EstadoOrden::PENDIENTE), 'por atender'],
        ['facturas.index', 'Facturación', 'document-text', $con(\App\Models\Factura::class, 'estado', EstadoFactura::EMITIDA), 'por cobrar'],
        ['reposiciones.index', 'Reposición', 'truck', $con(\App\Models\ReposicionInventario::class, 'estado', EstadoReposicion::BORRADOR), 'entradas por confirmar'],
        ['licencias.index', 'Licencias', 'key', $con(\App\Models\LicenciaLectura::class, 'estado', EstadoLicencia::ACTIVA), 'activas'],
        ['seguimientos.index', 'Favoritos y deseados', 'heart', $con(\App\Models\SeguimientoLibro::class, 'tipo', TipoSeguimiento::EN_ESPERA), 'en lista de deseados'],
    ];
    $catalogos = [
        ['libros', 'Libros', 'book-open', \App\Models\Libro::count()],
        ['categorias', 'Categorías', 'folder', \App\Models\Categoria::count()],
        ['etiquetas', 'Etiquetas', 'tag', \App\Models\Etiqueta::count()],
        ['autores', 'Autores', 'pencil-square', \App\Models\Autor::count()],
        ['clientes', 'Clientes', 'users', \App\Models\Cliente::count()],
        ['proveedores', 'Proveedores', 'building-storefront', \App\Models\Proveedor::count()],
    ];
    $ventas = app(\App\Services\ResumenVentas::class);
    $porMes = $ventas->porMes(6);
    $top = $ventas->masVendidos(5);
    $mayor = max(1, $top->max('unidades'));
@endphp

@section('content')
<div class="catalogo">
    <header>
        <h1 class="text-2xl font-semibold tracking-tight">Bienvenido, {{ auth()->user()->name }}</h1>
        <p class="text-sm text-stone-600">{{ ucfirst(now()->locale('es')->isoFormat('dddd D [de] MMMM')) }} · esto es lo que hay pendiente.</p>
    </header>

    <nav class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-5" aria-label="Módulos">
        @foreach ($modulos as [$ruta, $titulo, $icono, $cantidad, $contexto])
            <a href="{{ route($ruta) }}" class="tarjeta kpi group flex flex-col gap-3 p-4">
                <span class="flex items-center justify-between">
                    <span class="grid size-10 place-items-center rounded-xl bg-bosque-100 text-bosque-800"><x-dynamic-component :component="'heroicon-o-'.$icono" class="size-5" aria-hidden="true" /></span>
                    <x-heroicon-o-arrow-up-right class="size-4 text-bosque-500 opacity-40 transition-opacity duration-200 group-hover:opacity-100" aria-hidden="true" />
                </span>
                <span class="font-semibold leading-tight">{{ $titulo }}</span>
                <span class="mt-auto flex flex-wrap items-baseline gap-x-1.5">
                    <span class="text-3xl font-bold leading-none tabular-nums">{{ number_format($cantidad) }}</span>
                    <span class="text-xs text-stone-600">{{ $contexto }}</span>
                </span>
            </a>
        @endforeach
    </nav>

    <nav class="tarjeta mt-3 grid grid-cols-2 gap-1 p-2 sm:grid-cols-3 lg:grid-cols-6" aria-label="Catálogos">
        @foreach ($catalogos as [$clave, $titulo, $icono, $cantidad])
            <a href="{{ route("{$clave}.index") }}" class="fila flex items-center gap-2 rounded-lg px-3 py-2 text-sm">
                <x-dynamic-component :component="'heroicon-o-'.$icono" class="size-5 shrink-0 text-bosque-600" aria-hidden="true" />
                <span class="min-w-0 truncate font-medium">{{ $titulo }}</span>
                <span class="ml-auto tabular-nums text-stone-600">{{ number_format($cantidad) }}</span>
            </a>
        @endforeach
    </nav>

    <div class="mt-4 grid items-stretch gap-4 lg:grid-cols-[3fr_2fr]">
        <section class="tarjeta p-5" aria-labelledby="titulo-ventas">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 id="titulo-ventas" class="text-lg font-semibold">Ventas por mes</h2>
                <a href="{{ route('reportes.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-bosque-800 hover:underline">Ver reportes<x-heroicon-o-arrow-right class="size-4" aria-hidden="true" /></a>
            </div>
            <x-grafico-ventas :meses="$porMes" />
        </section>
        <section class="tarjeta p-5" aria-labelledby="titulo-top">
            <h2 id="titulo-top" class="text-lg font-semibold">Libros más vendidos</h2>
            @if ($top->isEmpty())
                <p class="mt-3 text-sm text-stone-600">Aún no hay facturas pagadas.</p>
            @else
                <p class="leyenda mt-1"><span><i class="serie-fisico"></i>Físico</span><span><i class="serie-digital"></i>Digital</span></p>
                <ol class="mt-3 grid gap-3">
                    @foreach ($top as $libro)
                        <li class="text-sm">
                            <span class="flex items-baseline justify-between gap-3">
                                <span class="min-w-0 truncate font-medium" title="{{ $libro['titulo'] }}">{{ $libro['titulo'] }}</span>
                                <span class="shrink-0 font-semibold tabular-nums">{{ $libro['unidades'] }} <span class="text-xs font-normal text-stone-600">uds.</span></span>
                            </span>
                            {{-- El largo compara con el primero; los tramos separan físico y digital. --}}
                            <span class="barra mt-1.5" style="width: {{ max(4, 100 * $libro['unidades'] / $mayor) }}%" role="img" aria-label="{{ $libro['fisico'] }} físicas y {{ $libro['digital'] }} digitales" title="{{ $libro['fisico'] }} físicas · {{ $libro['digital'] }} digitales">
                                @if ($libro['fisico'])<span class="serie-fisico" style="flex: {{ $libro['fisico'] }}"></span>@endif
                                @if ($libro['digital'])<span class="serie-digital" style="flex: {{ $libro['digital'] }}"></span>@endif
                            </span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>
    </div>
</div>
@endsection
