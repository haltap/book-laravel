@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight">Bienvenido, {{ auth()->user()->name }}</h1>
    <p class="mt-2 text-stone-600">Elija un módulo para comenzar.</p>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('ordenes.index') }}" class="tarjeta block p-5 hover:border-bosque-400">
            <h2 class="font-semibold">Órdenes de venta</h2>
            <p class="mt-1 text-sm text-stone-600">Registre pedidos de libros físicos y digitales y controle su estado.</p>
        </a>
        <a href="{{ route('facturas.index') }}" class="tarjeta block p-5 hover:border-bosque-400">
            <h2 class="font-semibold">Facturación</h2>
            <p class="mt-1 text-sm text-stone-600">Emita facturas con ISV, registre pagos que activan la lectura digital y anule con motivo.</p>
        </a>
        <a href="{{ route('reposiciones.index') }}" class="tarjeta block p-5 hover:border-bosque-400">
            <h2 class="font-semibold">Reposición de inventario</h2>
            <p class="mt-1 text-sm text-stone-600">Registre entradas de proveedores; al confirmarlas suben las existencias y se avisa a la lista de espera.</p>
        </a>
        <a href="{{ route('licencias.index') }}" class="tarjeta block p-5 hover:border-bosque-400">
            <h2 class="font-semibold">Licencias de lectura</h2>
            <p class="mt-1 text-sm text-stone-600">Acceso a los libros digitales pagados: lector virtual protegido, avance de lectura y revocación.</p>
        </a>
        <a href="{{ route('seguimientos.index') }}" class="tarjeta block p-5 hover:border-bosque-400">
            <h2 class="font-semibold">Favoritos y lista de espera</h2>
            <p class="mt-1 text-sm text-stone-600">Libros guardados por los clientes y aviso por correo cuando un agotado vuelve al inventario.</p>
        </a>
    </div>

    <h2 class="mt-10 text-xl font-semibold">Catálogos</h2>
    <div class="mt-3 flex flex-wrap gap-2">
        @foreach (['libros' => 'Libros', 'categorias' => 'Categorías', 'autores' => 'Autores', 'clientes' => 'Clientes', 'proveedores' => 'Proveedores'] as $clave => $texto)
            <a href="{{ route("{$clave}.index") }}" class="boton-secundario">{{ $texto }}</a>
        @endforeach
    </div>
@endsection
