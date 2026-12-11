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
