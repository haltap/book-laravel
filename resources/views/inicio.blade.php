@extends('layouts.app')

@section('title', 'Inicio')

@php
    $resumen = [
        ['Libros en el catálogo', \App\Models\Libro::count(), 'book-open'],
        ['Clientes registrados', \App\Models\Cliente::count(), 'users'],
        ['Órdenes por atender', \App\Models\OrdenVenta::whereHas('estado', fn ($q) => $q->where('codigo', 'PENDIENTE'))->count(), 'shopping-bag'],
        ['Licencias activas', \App\Models\LicenciaLectura::whereHas('estado', fn ($q) => $q->where('codigo', 'ACTIVA'))->count(), 'key'],
    ];
    $modulos = [
        ['ordenes.index', 'Órdenes de venta', 'Registre pedidos de libros físicos y digitales y controle su estado.', 'shopping-bag'],
        ['facturas.index', 'Facturación', 'Emita facturas con ISV, registre pagos que activan la lectura digital y anule con motivo.', 'document-text'],
        ['reposiciones.index', 'Reposición de inventario', 'Registre entradas de proveedores; al confirmarlas suben las existencias y se avisa a la lista de espera.', 'truck'],
        ['licencias.index', 'Licencias de lectura', 'Acceso a los libros digitales pagados: lector virtual protegido, avance de lectura y revocación.', 'key'],
        ['seguimientos.index', 'Favoritos y lista de espera', 'Libros guardados por los clientes y aviso por correo cuando un agotado vuelve al inventario.', 'heart'],
    ];
@endphp

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight">Bienvenido, {{ auth()->user()->name }}</h1>
    <p class="mt-2 text-stone-600">Resumen de hoy y accesos a cada módulo.</p>

    <dl class="mt-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach ($resumen as [$etiqueta, $cantidad, $icono])
            <div class="tarjeta flex items-center gap-3 p-4">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-bosque-100 text-bosque-800">
                    <x-dynamic-component :component="'heroicon-o-'.$icono" class="size-5" aria-hidden="true" />
                </span>
                <div>
                    <dd class="font-display text-2xl font-semibold leading-none text-tinta">{{ number_format($cantidad) }}</dd>
                    <dt class="mt-1 text-xs text-stone-600">{{ $etiqueta }}</dt>
                </div>
            </div>
        @endforeach
    </dl>

    @php $ventas = app(\App\Services\ResumenVentas::class); $porMes = $ventas->porMes(6); $top = $ventas->masVendidos(5); @endphp
    <div class="mt-8 grid items-start gap-4 lg:grid-cols-[3fr_2fr]">
        <section class="tarjeta p-5" aria-labelledby="titulo-ventas">
            <h2 id="titulo-ventas" class="text-lg font-semibold">Ventas por mes</h2>
            <x-grafico-ventas :meses="$porMes" />
        </section>
        <section class="tarjeta p-5" aria-labelledby="titulo-top">
            <h2 id="titulo-top" class="text-lg font-semibold">Libros más vendidos</h2>
            @if ($top->isEmpty())
                <p class="mt-3 text-sm text-stone-600">Aún no hay facturas pagadas.</p>
            @else
                <ol class="mt-3 grid gap-3">
                    @foreach ($top as $i => $libro)
                        <li class="grid grid-cols-[1.75rem_1fr_auto] items-center gap-x-2 gap-y-1 text-sm">
                            <span class="grid size-7 place-items-center rounded-full bg-bosque-100 text-xs font-semibold text-bosque-800">{{ $i + 1 }}</span>
                            <span class="font-medium leading-snug">{{ $libro['titulo'] }}</span>
                            <span class="tabular-nums font-semibold text-tinta">{{ $libro['unidades'] }} <span class="text-xs font-normal text-stone-600">uds.</span></span>
                            <span></span>
                            <span class="col-span-2 flex h-2 overflow-hidden rounded-full bg-stone-100" role="img" aria-label="{{ $libro['fisico'] }} físicas y {{ $libro['digital'] }} digitales">
                                <span class="bg-tierra" style="width: {{ $libro['unidades'] ? 100 * $libro['fisico'] / $libro['unidades'] : 0 }}%"></span>
                                <span class="bg-bosque-700" style="width: {{ $libro['unidades'] ? 100 * $libro['digital'] / $libro['unidades'] : 0 }}%"></span>
                            </span>
                            <span></span>
                            <span class="col-span-2 text-xs text-stone-600">{{ $libro['fisico'] }} físicas · {{ $libro['digital'] }} digitales</span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>
    </div>

    <h2 class="mt-10 text-xl font-semibold">Módulos</h2>
    <div class="mt-3 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($modulos as [$ruta, $titulo, $texto, $icono])
            <a href="{{ route($ruta) }}" class="tarjeta group block p-5 transition hover:-translate-y-0.5 hover:border-bosque-400 hover:shadow-md">
                <span class="grid size-10 place-items-center rounded-lg bg-bosque-100 text-bosque-800 transition group-hover:bg-bosque-700 group-hover:text-white">
                    <x-dynamic-component :component="'heroicon-o-'.$icono" class="size-5" aria-hidden="true" />
                </span>
                <h3 class="mt-3 font-semibold">{{ $titulo }}</h3>
                <p class="mt-1 text-sm text-stone-600">{{ $texto }}</p>
            </a>
        @endforeach
    </div>

    <h2 class="mt-10 text-xl font-semibold">Catálogos</h2>
    <div class="mt-3 flex flex-wrap gap-2">
        @foreach (['libros' => 'Libros', 'categorias' => 'Categorías', 'autores' => 'Autores', 'clientes' => 'Clientes', 'proveedores' => 'Proveedores'] as $clave => $texto)
            <a href="{{ route("{$clave}.index") }}" class="boton-secundario">{{ $texto }}</a>
        @endforeach
    </div>
@endsection
