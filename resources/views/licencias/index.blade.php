@extends('layouts.app')

@section('title', 'Licencias de lectura')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-semibold tracking-tight">Licencias de lectura</h1>
        <a href="{{ route('licencias.create') }}" class="boton-primario">Nueva licencia</a>
    </div>

<div class="mt-6">
<x-barra-filtros :action="route('licencias.index')" region="licencias-region" etiqueta="Buscar licencias" ayuda="Licencia, cliente, libro, ISBN o factura" :filtros="$filtros" :span="8"
    :ordenes="\App\Queries\LicenciaQuery::ORDENES" :por-pagina="false">
    <x-filtro name="estado" label="Estado" vacio="Todos" :valor="$filtros['estado'] ?? ''" :opciones="$estados->pluck('nombre', 'codigo')" />
    <x-filtro name="etapa" label="Lectura" vacio="Todos" :valor="$filtros['etapa'] ?? ''" :opciones="$etapas" />
    <x-filtro name="fecha_desde" label="Activada desde" tipo="date" :valor="$filtros['fecha_desde'] ?? ''" />
    <x-filtro name="fecha_hasta" label="Hasta" tipo="date" :valor="$filtros['fecha_hasta'] ?? ''" />
</x-barra-filtros>
</div>

    @error('q')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror

    <div id="licencias-region" data-list-region class="mt-4">
        @include('licencias._tabla')
    </div>
@endsection
