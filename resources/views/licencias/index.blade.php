@extends('layouts.app')

@section('title', 'Licencias de lectura')

@section('content')
    <x-encabezado-modulo titulo="Licencias de lectura" rotulo="Sala digital" icono="key" nota="Quién puede leer qué, y cuánto lleva leído.">
        <a href="{{ route('licencias.create') }}" class="boton-primario">Nueva licencia</a>
    </x-encabezado-modulo>

<div class="mt-6">
<x-barra-filtros :action="route('licencias.index')" region="licencias-region" etiqueta="Buscar licencias" ayuda="Licencia, cliente, libro, ISBN o factura" :filtros="$filtros"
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
