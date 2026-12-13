@extends('layouts.app')

@section('title', 'Reportes')

@push('head')
    @vite('resources/js/reportes.js')
    <style>
        @media print {
            header, nav, footer, .no-imprimir, #saltar { display: none !important; }
            body { background: #fff !important; }
            .tarjeta { break-inside: avoid; box-shadow: none !important; }
            .grafico { height: 260px !important; }
        }
    </style>
@endpush

@section('content')
<div class="catalogo">
    @php
        $f = $datos['filtros'];
        $t = $datos['totales'];
        $l = $datos['lectura'];
        $dinero = fn ($v) => 'L '.number_format($v, 2);
        $json = ['meses' => $datos['meses'], 'categorias' => $datos['categorias']->take(8)->values(), 'lectura' => $l];
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Reportes y analítica</h1>
            <p class="text-sm text-stone-600">Del {{ \Carbon\Carbon::parse($f['desde'])->isoFormat('D MMM YYYY') }} al {{ \Carbon\Carbon::parse($f['hasta'])->isoFormat('D MMM YYYY') }} · solo facturas pagadas, sin ISV.</p>
        </div>
        <div class="no-imprimir flex flex-wrap gap-2">
            <a href="{{ request()->fullUrlWithQuery(['exportar' => 'csv']) }}" class="boton-secundario"><x-heroicon-o-arrow-down-tray class="size-4" aria-hidden="true" />Exportar CSV</a>
            <button type="button" onclick="window.print()" class="boton-secundario"><x-heroicon-o-printer class="size-4" aria-hidden="true" />Imprimir</button>
        </div>
    </div>

    @php
        $rangos = [
            'Este mes' => [now()->startOfMonth(), now()],
            'Últimos 30 días' => [now()->subDays(29), now()],
            'Últimos 6 meses' => [now()->subMonths(6)->addDay(), now()],
            'Este año' => [now()->startOfYear(), now()],
        ];
    @endphp
    <div class="tarjeta no-imprimir mt-4 p-4">
    <div class="flex flex-wrap items-center gap-2 border-b border-stone-100 pb-3 text-sm" role="group" aria-label="Rangos rápidos">
        <span class="font-medium text-stone-600">Rango rápido:</span>
        @foreach ($rangos as $texto => [$d, $h])
            @php $activo = $f['desde'] === $d->format('Y-m-d') && $f['hasta'] === $h->format('Y-m-d'); @endphp
            <a href="{{ route('reportes.index', array_filter(['desde' => $d->format('Y-m-d'), 'hasta' => $h->format('Y-m-d'), 'formato' => $f['formato'] ?: null, 'categoria' => $f['categoria'] ?: null])) }}"
               @class(['pedido-pestana', 'pedido-pestana-activa' => $activo]) @if ($activo) aria-current="true" @endif>{{ $texto }}</a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('reportes.index') }}" class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-5 lg:items-start" aria-label="Filtros del reporte">
        <div><label for="desde" class="etiqueta">Desde</label><input id="desde" name="desde" type="date" value="{{ $f['desde'] }}" class="campo"></div>
        <div><label for="hasta" class="etiqueta">Hasta</label><input id="hasta" name="hasta" type="date" value="{{ $f['hasta'] }}" class="campo"></div>
        <div>
            <label for="formato" class="etiqueta">Formato</label>
            <select id="formato" name="formato" class="campo">
                @foreach ($formatos as $clave => $texto)<option value="{{ $clave }}" @selected($f['formato'] === $clave)>{{ $texto }}</option>@endforeach
            </select>
        </div>
        <div>
            <label for="categoria" class="etiqueta">Categoría</label>
            <select id="categoria" name="categoria" class="campo" data-buscable="Buscar categoría…">
                <option value="">Todas</option>
                @foreach ($categorias as $id => $nombre)<option value="{{ $id }}" @selected((int) $f['categoria'] === $id)>{{ $nombre }}</option>@endforeach
            </select>
        </div>
        <div class="flex items-end gap-2 lg:pt-6">
            <button type="submit" class="boton-primario"><x-heroicon-o-funnel class="size-4" aria-hidden="true" />Aplicar</button>
            <a href="{{ route('reportes.index') }}" class="boton-secundario">Limpiar</a>
        </div>
    </form>
    </div>

    @if ($errores)
        <x-aviso tipo="error" class="mt-3">
            @foreach ($errores as $e)<p>{{ $e }}</p>@endforeach
            <p class="mt-1">Se muestra el rango predeterminado (últimos 6 meses).</p>
        </x-aviso>
    @endif

    @php
        $unidadesFisicas = collect($datos['meses'])->sum('unidadesFisico');
        $parteDigital = $t['ingresos'] > 0 ? round(100 * $t['digital'] / $t['ingresos']) : 0;
    @endphp
    <div class="mt-4">
        @include('catalogos._cifras', ['cifras' => [
            ['Ingresos', $dinero($t['ingresos']), 'banknotes', 'Sin ISV, en el período'],
            ['Unidades vendidas', number_format($t['unidades']), 'book-open', $unidadesFisicas.' físicas · '.($t['unidades'] - $unidadesFisicas).' digitales'],
            ['Facturas pagadas', number_format($t['facturas']), 'document-text', $t['facturas'] ? 'Promedio: '.$dinero($t['ingresos'] / $t['facturas']) : 'Sin facturas'],
            ['Venta digital', $parteDigital.' %', 'device-tablet', 'Físico '.$dinero($t['fisico']).' · digital '.$dinero($t['digital'])],
        ]])
    </div>

    @if ($t['unidades'] === 0)
        <div class="tarjeta mt-4 p-6 text-center text-sm text-stone-700">
            <x-heroicon-o-chart-bar class="mx-auto size-8 text-bosque-600" aria-hidden="true" />
            <p class="mt-2 font-medium">No hay ventas pagadas con estos filtros.</p>
            <p class="mt-1">Amplíe el rango de fechas o pruebe otro formato o categoría.</p>
        </div>
    @endif

    <section class="tarjeta mt-4 p-5" aria-labelledby="t-meses">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 id="t-meses" class="text-lg font-semibold">Ingresos por mes</h2>
            <p class="leyenda" aria-hidden="true"><span><i class="serie-fisico"></i>Físico</span><span><i class="serie-digital"></i>Digital</span></p>
        </div>
        <div class="grafico mt-3 h-72"><canvas id="graf-meses" role="img" aria-label="Barras apiladas de ingresos mensuales físicos y digitales con el total sobre cada mes. Los mismos datos están en la tabla siguiente."></canvas></div>
        <details class="mt-3 text-sm"><summary class="cursor-pointer font-medium text-bosque-800">Ver tabla de datos</summary>
            <div class="mt-2 overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="text-xs uppercase text-stone-600"><tr><th class="py-1 pr-3">Mes</th><th class="pr-3 text-right">Físico</th><th class="pr-3 text-right">Digital</th><th class="pr-3 text-right">Total</th><th class="pr-3 text-right">Uds. físicas</th><th class="text-right">Uds. digitales</th></tr></thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($datos['meses'] as $m)
                            <tr><td class="py-1 pr-3 font-medium">{{ $m['etiqueta'] }}</td><td class="pr-3 text-right">{{ $dinero($m['fisico']) }}</td><td class="pr-3 text-right">{{ $dinero($m['digital']) }}</td><td class="pr-3 text-right font-medium">{{ $dinero($m['total']) }}</td><td class="pr-3 text-right">{{ $m['unidadesFisico'] }}</td><td class="text-right">{{ $m['unidadesDigital'] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    </section>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <section class="tarjeta flex flex-col p-5" aria-labelledby="t-cat">
            <h2 id="t-cat" class="text-lg font-semibold">Géneros más vendidos</h2>
            <p class="text-xs text-stone-600">Unidades vendidas; pase el cursor para ver los ingresos.</p>
            @if ($datos['categorias']->isEmpty())
                <p class="mt-2 text-sm text-stone-600">Sin ventas en el período.</p>
            @else
                <div class="grafico mt-3" style="height: {{ max(8, min(8, $datos['categorias']->count()) * 2.25) }}rem"><canvas id="graf-categorias" role="img" aria-label="Barras horizontales de unidades vendidas por categoría. Los datos están en la tabla."></canvas></div>
                <details class="mt-auto pt-3 text-sm">
                    <summary class="cursor-pointer font-medium text-bosque-800">Ver tabla de datos</summary>
                    <table class="mt-2 w-full text-left tabular-nums">
                        <thead class="text-xs uppercase text-stone-600"><tr><th class="py-1">Categoría</th><th class="text-right">Uds.</th><th class="text-right">Ingresos</th></tr></thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach ($datos['categorias'] as $c)<tr><td class="py-1">{{ $c['nombre'] }}</td><td class="text-right">{{ $c['unidades'] }}</td><td class="text-right">{{ $dinero($c['ingresos']) }}</td></tr>@endforeach
                        </tbody>
                    </table>
                </details>
            @endif
        </section>

        <section class="tarjeta flex flex-col p-5" aria-labelledby="t-lect">
            <h2 id="t-lect" class="text-lg font-semibold">Tasa de lectura digital</h2>
            @if ($l['total'] === 0)
                <p class="mt-2 text-sm text-stone-600">No hay licencias activas en el período.</p>
            @else
                <p class="text-xs text-stone-600">Cómo van las {{ $l['total'] }} licencias activas.</p>
                <div class="my-auto grid items-center gap-5 pt-3 sm:grid-cols-[12rem_1fr]">
                    <div class="relative mx-auto size-48">
                        <div class="grafico size-full"><canvas id="graf-lectura" role="img" aria-label="Dona de licencias: {{ $l['sinIniciar'] }} sin iniciar, {{ $l['enProgreso'] }} en progreso, {{ $l['terminados'] }} terminadas."></canvas></div>
                        <p class="pointer-events-none absolute inset-0 grid place-content-center text-center">
                            <span class="text-3xl font-bold tabular-nums">{{ round($l['terminados'] * 100 / $l['total']) }} %</span>
                            <span class="text-xs text-stone-600">terminadas</span>
                        </p>
                    </div>
                    <ul class="grid gap-3 text-sm">
                        @foreach ([['Sin iniciar', $l['sinIniciar']], ['En progreso', $l['enProgreso']], ['Terminadas', $l['terminados']]] as $n => [$rotulo, $cantidad])
                            <li class="flex items-center gap-2 border-b border-stone-100 pb-2">
                                <i class="size-3 rounded-sm" style="background: var(--orden-{{ $n + 1 }})" aria-hidden="true"></i>
                                <span class="flex-1">{{ $rotulo }}</span>
                                <strong class="tabular-nums">{{ $cantidad }}</strong>
                                <span class="w-12 text-right text-xs tabular-nums text-stone-600">{{ round($cantidad * 100 / $l['total']) }} %</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>
    </div>

    <section class="tarjeta mt-4 p-4" aria-labelledby="t-pdf">
        <h2 id="t-pdf" class="flex items-center gap-2 text-lg font-semibold"><x-heroicon-o-document-arrow-down class="size-5 text-tierra-oscura" aria-hidden="true" />Reportes en PDF</h2>
        <p class="text-xs text-stone-600">Se generan con los filtros de arriba (período, formato y categoría). Incluyen encabezado de B.O.O.K., fecha, usuario y numeración de páginas.</p>
        <ul class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($pdfs as $clave => $pdf)
                <li class="flex flex-col rounded-lg border border-bosque-100 bg-bosque-50 p-3">
                    <p class="font-semibold text-tinta">{{ $pdf['titulo'] }}</p>
                    <p class="mt-1 flex-1 text-xs text-stone-600">{{ $pdf['descripcion'] }}</p>
                    <a href="{{ route('reportes.pdf', ['tipo' => $clave] + request()->only(['desde', 'hasta', 'formato', 'categoria'])) }}" data-pdf
                       class="{{ $clave === 'ejecutivo' ? 'boton-primario' : 'boton-secundario' }} mt-3">
                        <x-heroicon-o-arrow-down-tray class="size-4" aria-hidden="true" /><span data-pdf-texto>Descargar PDF</span><span class="sr-only"> de {{ $pdf['titulo'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="tarjeta mt-4 p-4" aria-labelledby="t-libros">
        <h2 id="t-libros" class="text-lg font-semibold">Libros más vendidos</h2>
        @if ($datos['libros']->isEmpty())
            <p class="mt-2 text-sm text-stone-600">Sin ventas en el período.</p>
        @else
            <div class="mt-2 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-stone-600"><tr><th class="py-1 pr-3">#</th><th class="pr-3">Título</th><th class="pr-3">Formato</th><th class="pr-3 text-right">Uds.</th><th class="pr-3 text-right">Ingresos</th><th class="text-right">Existencias</th></tr></thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($datos['libros'] as $i => $libro)
                            <tr class="hover:bg-bosque-50">
                                <td class="py-1.5 pr-3 text-stone-600">{{ $i + 1 }}</td>
                                <td class="pr-3 font-medium">{{ $libro['titulo'] }}</td>
                                <td class="pr-3"><span class="insignia border border-bosque-300 bg-bosque-100 text-bosque-800">{{ $libro['formato'] }}</span></td>
                                <td class="pr-3 text-right">{{ $libro['unidades'] }}</td>
                                <td class="pr-3 text-right font-medium text-tierra-oscura">{{ $dinero($libro['ingresos']) }}</td>
                                <td class="text-right">{{ $libro['existencias'] === null ? 'Digital' : $libro['existencias'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <section class="tarjeta p-4" aria-labelledby="t-av">
            <h2 id="t-av" class="text-lg font-semibold">Autores más vendidos</h2>
            @forelse ($datos['autoresVendidos'] as $a)
                @if ($loop->first)<ol class="mt-2 divide-y divide-stone-100 text-sm">@endif
                <li class="py-1.5">
                    <div class="flex justify-between gap-2"><span class="font-medium">{{ $loop->iteration }}. {{ $a['nombre'] }}</span><span class="tabular-nums text-stone-600">{{ $a['unidades'] }} uds. · {{ $dinero($a['ingresos']) }}</span></div>
                    <span class="barra mt-1" style="width: {{ max(3, 100 * $a['unidades'] / max(1, collect($datos['autoresVendidos'])->max('unidades'))) }}%" aria-hidden="true"><span class="serie-unica" style="flex: 1"></span></span>
                </li>
                @if ($loop->last)</ol>@endif
            @empty
                <p class="mt-2 text-sm text-stone-600">Sin ventas en el período.</p>
            @endforelse
        </section>
        <section class="tarjeta p-4" aria-labelledby="t-al">
            <h2 id="t-al" class="text-lg font-semibold">Autores más leídos</h2>
            @forelse ($datos['autoresLeidos'] as $a)
                @if ($loop->first)<ol class="mt-2 divide-y divide-stone-100 text-sm">@endif
                <li class="py-1.5">
                    <div class="flex justify-between gap-2"><span class="font-medium">{{ $loop->iteration }}. {{ $a['nombre'] }}</span><span class="text-stone-600">{{ $a['licencias'] }} lector(es) · {{ $a['terminados'] }} terminó</span></div>
                    <div class="mt-1 h-2 overflow-hidden rounded-full bg-bosque-100" role="img" aria-label="Avance promedio {{ $a['avance'] }} %"><div class="serie-unica h-full" style="width: {{ min(100, $a['avance']) }}%"></div></div>
                    <span class="text-xs text-stone-600">Avance promedio {{ $a['avance'] }} %</span>
                </li>
                @if ($loop->last)</ol>@endif
            @empty
                <p class="mt-2 text-sm text-stone-600">Sin lecturas en el período.</p>
            @endforelse
        </section>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        <section class="tarjeta p-4" aria-labelledby="t-ag">
            <h2 id="t-ag" class="flex items-center gap-2 text-lg font-semibold">Agotados <span class="insignia bg-red-100 text-red-800">{{ $datos['inventario']['agotados']->count() }}</span></h2>
            <ul class="mt-2 divide-y divide-stone-100 text-sm">
                @forelse ($datos['inventario']['agotados'] as $libro)<li class="py-1.5"><a href="{{ route('libros.show', $libro->libroId) }}" class="font-medium text-bosque-800 hover:underline">{{ $libro->titulo }}</a></li>@empty<li class="py-1.5 text-stone-600">Ninguno.</li>@endforelse
            </ul>
        </section>
        <section class="tarjeta p-4" aria-labelledby="t-bj">
            <h2 id="t-bj" class="flex items-center gap-2 text-lg font-semibold">Stock bajo <span class="insignia bg-[#F3E9DF] dark:bg-[#3B3A22] text-tierra-oscura">{{ $datos['inventario']['bajos']->count() }}</span></h2>
            <ul class="mt-2 divide-y divide-stone-100 text-sm">
                @forelse ($datos['inventario']['bajos'] as $libro)<li class="flex justify-between gap-2 py-1.5"><a href="{{ route('libros.show', $libro->libroId) }}" class="font-medium text-bosque-800 hover:underline">{{ $libro->titulo }}</a><span class="text-stone-600">{{ $libro->existenciasFisicas }} uds.</span></li>@empty<li class="py-1.5 text-stone-600">Ninguno.</li>@endforelse
            </ul>
        </section>
        <section class="tarjeta p-4" aria-labelledby="t-es">
            <h2 id="t-es" class="text-lg font-semibold">Más esperados en lista de deseados</h2>
            <ul class="mt-2 divide-y divide-stone-100 text-sm">
                @forelse ($datos['esperados'] as $e)<li class="flex justify-between gap-2 py-1.5"><span class="font-medium">{{ $e['titulo'] }}</span><span class="text-stone-600">{{ $e['esperan'] }} esperan</span></li>@empty<li class="py-1.5 text-stone-600">Nadie en espera.</li>@endforelse
            </ul>
        </section>
    </div>

    <script type="application/json" id="datos-reportes">@json($json)</script>
</div>
@endsection
