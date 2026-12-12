@extends('layouts.app')

@section('title', 'Reposición de inventario')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-semibold tracking-tight">Reposición de inventario</h1>
        <a href="{{ route('reposiciones.create') }}" class="boton-primario">Nueva entrada</a>
    </div>

<div class="mt-6">
<x-barra-filtros :action="route('reposiciones.index')" region="reposiciones-region" etiqueta="Buscar entradas" ayuda="Entrada, documento, libro, ISBN o proveedor" :filtros="$filtros" :span="8"
    :ordenes="\App\Queries\ReposicionQuery::ORDENES" :por-pagina="false">
    <x-filtro name="estado" label="Estado" vacio="Todos" :valor="$filtros['estado'] ?? ''" :opciones="$estados->pluck('nombre', 'codigo')" />
    <x-filtro name="proveedor" label="Proveedor" vacio="Todos" :valor="$filtros['proveedor'] ?? ''" :opciones="$proveedores->pluck('razonSocial', 'proveedorId')" />
    <x-filtro name="fecha_desde" label="Recibido desde" tipo="date" :valor="$filtros['fecha_desde'] ?? ''" />
    <x-filtro name="fecha_hasta" label="Hasta" tipo="date" :valor="$filtros['fecha_hasta'] ?? ''" />
</x-barra-filtros>
</div>

    @error('q')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror

    <div id="reposiciones-region" data-list-region class="mt-4">
        @include('reposiciones._tabla')
    </div>
@endsection
