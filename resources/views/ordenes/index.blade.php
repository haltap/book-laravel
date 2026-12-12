@extends('layouts.app')

@section('title', 'Órdenes de venta')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-semibold tracking-tight">Órdenes de venta</h1>
        <a href="{{ route('ordenes.create') }}" class="boton-primario">Nueva orden</a>
    </div>

<div class="mt-6">
<x-barra-filtros :action="route('ordenes.index')" region="ordenes-region" etiqueta="Buscar órdenes" ayuda="Número, cliente, libro o ISBN" :filtros="$filtros" :span="8"
    :ordenes="\App\Queries\OrdenVentaQuery::ORDENES" :por-pagina="false">
    <x-filtro name="estado" label="Estado" vacio="Todos" :valor="$filtros['estado'] ?? ''" :opciones="$estados->pluck('nombre', 'codigo')" />
    <x-filtro name="modalidad" label="Modalidad" vacio="Todos" :valor="$filtros['modalidad'] ?? ''" :opciones="$modalidades->pluck('nombre', 'codigo')" />
    <x-filtro name="fecha_desde" label="Desde" tipo="date" :valor="$filtros['fecha_desde'] ?? ''" />
    <x-filtro name="fecha_hasta" label="Hasta" tipo="date" :valor="$filtros['fecha_hasta'] ?? ''" />
</x-barra-filtros>
</div>

    @error('q')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror

    <div id="ordenes-region" data-list-region class="mt-4">
        @include('ordenes._tabla')
    </div>
@endsection
