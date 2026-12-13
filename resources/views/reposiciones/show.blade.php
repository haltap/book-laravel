@extends('layouts.app')

@php use App\Models\Catalogos\EstadoReposicion; $codigo = $entrada->estado->codigo; @endphp

@section('title', "Entrada {$entrada->numeroEntrada}")

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('reposiciones') }}" class="hover:underline">Reposición de inventario</a> /</nav>
    <div class="mt-1 flex flex-wrap items-center justify-between gap-3">
        <h1 class="flex flex-wrap items-center gap-3 text-2xl font-semibold tracking-tight">
            Entrada {{ $entrada->numeroEntrada }} <x-estado-reposicion :estado="$entrada->estado" />
        </h1>
        <div class="flex flex-wrap gap-2">
            @if ($codigo === EstadoReposicion::BORRADOR)
                <a href="{{ route('reposiciones.edit', $entrada->reposicionInventarioId) }}" class="boton-secundario">Editar</a>
                <form method="POST" action="{{ route('reposiciones.confirmar', $entrada->reposicionInventarioId) }}"
                      data-confirmar="¿Confirmar la entrada? Se {{ $entrada->cantidadRecibida === 1 ? 'sumará 1 ejemplar' : 'sumarán '.$entrada->cantidadRecibida.' ejemplares' }} de «{{ $entrada->libro->titulo }}» y se avisará a la lista de deseados.">
                    @csrf
                    <button type="submit" class="boton-primario">Confirmar entrada</button>
                </form>
            @endif
            @if (in_array($codigo, [EstadoReposicion::BORRADOR, EstadoReposicion::CONFIRMADA], true))
                <form method="POST" action="{{ route('reposiciones.anular', $entrada->reposicionInventarioId) }}"
                      data-confirmar="¿Anular la entrada {{ $entrada->numeroEntrada }}?{{ $codigo === EstadoReposicion::CONFIRMADA ? ' Se restarán las existencias que sumó.' : '' }}">
                    @csrf
                    <button type="submit" class="boton-peligro">Anular</button>
                </form>
            @endif
            @if (in_array($codigo, [EstadoReposicion::BORRADOR, EstadoReposicion::ANULADA], true))
                <form method="POST" action="{{ route('reposiciones.destroy', $entrada->reposicionInventarioId) }}"
                      data-confirmar="¿Eliminar la entrada {{ $entrada->numeroEntrada }}? Dejará de aparecer en el listado.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="boton-peligro">Eliminar</button>
                </form>
            @endif
        </div>
    </div>

    <dl class="tarjeta mt-6 grid gap-4 p-5 text-sm sm:grid-cols-2 lg:grid-cols-4">
        <div class="sm:col-span-2"><dt class="text-stone-500">Libro</dt><dd class="font-medium">{{ $entrada->libro->titulo }} <span class="font-mono text-xs text-stone-500">{{ $entrada->libro->isbn }}</span></dd></div>
        <div><dt class="text-stone-500">Existencias actuales</dt><dd class="font-medium tabular-nums">{{ $entrada->libro->existenciasFisicas }}</dd></div>
        <div><dt class="text-stone-500">Proveedor</dt><dd class="font-medium">{{ $entrada->proveedor->razonSocial }}</dd></div>
        <div><dt class="text-stone-500">Documento del proveedor</dt><dd class="font-medium">{{ $entrada->numeroDocumentoProveedor }}</dd></div>
        <div><dt class="text-stone-500">Recepción</dt><dd class="font-medium">{{ $entrada->fechaRecepcion->format('d/m/Y') }}</dd></div>
        <div><dt class="text-stone-500">Confirmación</dt><dd class="font-medium">{{ $entrada->fechaConfirmacion?->format('d/m/Y H:i') ?? '—' }}</dd></div>
        <div><dt class="text-stone-500">Cantidad recibida</dt><dd class="font-medium tabular-nums">{{ $entrada->cantidadRecibida }}</dd></div>
        <div><dt class="text-stone-500">Costo unitario</dt><dd class="font-medium tabular-nums">L {{ number_format($entrada->costoUnitario, 2) }}</dd></div>
        <div><dt class="text-stone-500">Costo total</dt><dd class="font-semibold tabular-nums">L {{ number_format($entrada->costoTotal, 2) }}</dd></div>
    </dl>
@endsection
