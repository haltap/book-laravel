@extends('layouts.app')

@php use App\Models\Catalogos\EstadoLicencia; $activa = $licencia->estado->codigo === EstadoLicencia::ACTIVA; @endphp

@section('title', "Licencia {$licencia->codigoLicencia}")

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('licencias') }}" class="hover:underline">Licencias de lectura</a> /</nav>
    <div class="mt-1 flex flex-wrap items-center justify-between gap-3">
        <h1 class="flex flex-wrap items-center gap-3 text-2xl font-semibold tracking-tight">
            Licencia {{ $licencia->codigoLicencia }} <x-estado-licencia :estado="$licencia->estado" />
        </h1>
        <div class="flex flex-wrap gap-2">
            @if ($puedeLeer)
                <a href="{{ route('licencias.leer', $licencia->licenciaLecturaId) }}" class="boton-primario">Abrir lector</a>
            @endif
            @if ($activa)
                <a href="{{ route('licencias.edit', $licencia->licenciaLecturaId) }}" class="boton-secundario">Registrar avance</a>
                <form method="POST" action="{{ route('licencias.revocar', $licencia->licenciaLecturaId) }}"
                      data-confirmar="¿Revocar la licencia {{ $licencia->codigoLicencia }}? {{ $licencia->cliente->nombreCompleto }} ya no podrá abrir el libro.">
                    @csrf
                    <button type="submit" class="boton-peligro">Revocar</button>
                </form>
            @else
                <form method="POST" action="{{ route('licencias.reactivar', $licencia->licenciaLecturaId) }}">
                    @csrf
                    <button type="submit" class="boton-secundario">Reactivar</button>
                </form>
                <form method="POST" action="{{ route('licencias.destroy', $licencia->licenciaLecturaId) }}"
                      data-confirmar="¿Eliminar la licencia {{ $licencia->codigoLicencia }}? Dejará de aparecer en el listado.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="boton-peligro">Eliminar</button>
                </form>
            @endif
        </div>
    </div>

    <dl class="tarjeta mt-6 grid gap-4 p-5 text-sm sm:grid-cols-2 lg:grid-cols-4">
        <div class="sm:col-span-2"><dt class="text-stone-500">Libro</dt><dd class="font-medium">{{ $licencia->libro->titulo }} <span class="font-mono text-xs text-stone-500">{{ $licencia->libro->isbn }}</span></dd></div>
        <div class="sm:col-span-2"><dt class="text-stone-500">Cliente</dt><dd class="font-medium">{{ $licencia->cliente->nombreCompleto }} <span class="font-mono text-xs text-stone-500">{{ $licencia->cliente->codigo }}</span></dd></div>
        <div>
            <dt class="text-stone-500">Factura</dt>
            <dd class="font-medium"><a href="{{ route('facturas.show', $licencia->facturaId) }}" class="text-bosque-800 hover:underline">{{ $licencia->factura->numeroFactura }}</a> <span class="text-xs text-stone-500">({{ $licencia->factura->estado->nombre }})</span></dd>
        </div>
        <div><dt class="text-stone-500">Activación</dt><dd class="font-medium">{{ $licencia->fechaActivacion->format('d/m/Y H:i') }}</dd></div>
        <div><dt class="text-stone-500">Último acceso</dt><dd class="font-medium">{{ $licencia->fechaUltimoAcceso?->format('d/m/Y H:i') ?? 'Nunca' }}</dd></div>
        <div><dt class="text-stone-500">Revocación</dt><dd class="font-medium">{{ $licencia->fechaRevocacion?->format('d/m/Y H:i') ?? '—' }}</dd></div>
        <div><dt class="text-stone-500">Página actual</dt><dd class="font-medium tabular-nums">{{ $licencia->paginaActual }}</dd></div>
        <div class="sm:col-span-2 lg:col-span-3">
            <dt class="text-stone-500">Avance · {{ \App\Http\Requests\Licencia\IndexLicenciaRequest::ETAPAS[$licencia->etapaLectura] }}</dt>
            <dd class="mt-1"><x-avance-lectura :porcentaje="$licencia->porcentajeAvance" /></dd>
        </div>
    </dl>
@endsection
