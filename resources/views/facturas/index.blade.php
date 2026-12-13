@extends('layouts.app')

@section('title', 'Facturación')

@section('content')
    <x-encabezado-modulo titulo="Facturación" rotulo="Caja" icono="document-text" nota="Comprobantes emitidos, pagados y anulados.">
        <a href="{{ route('facturas.create') }}" class="boton-primario">Emitir factura</a>
    </x-encabezado-modulo>

<div class="mt-6">
<x-barra-filtros :action="route('facturas.index')" region="facturas-region" etiqueta="Buscar facturas" ayuda="Número, cliente, RTN u orden" :filtros="$filtros"
    :ordenes="\App\Queries\FacturaQuery::ORDENES" :por-pagina="false">
    <x-filtro name="estado" label="Estado" vacio="Todos" :valor="$filtros['estado'] ?? ''" :opciones="$estados->pluck('nombre', 'codigo')" />
    <x-filtro name="metodo_pago" label="Método de pago" vacio="Todos" :valor="$filtros['metodo_pago'] ?? ''" :opciones="$metodos->pluck('nombre', 'codigo')" />
    <x-filtro name="fecha_desde" label="Desde" tipo="date" :valor="$filtros['fecha_desde'] ?? ''" />
    <x-filtro name="fecha_hasta" label="Hasta" tipo="date" :valor="$filtros['fecha_hasta'] ?? ''" />
</x-barra-filtros>
</div>

    @error('q')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror

    <div id="facturas-region" data-list-region class="mt-4">
        @include('facturas._tabla')
    </div>
@endsection
