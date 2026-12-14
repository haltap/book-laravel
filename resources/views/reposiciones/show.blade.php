@extends('layouts.app')

@php use App\Models\Catalogos\EstadoReposicion; $codigo = $entrada->estado->codigo; @endphp

@section('title', "Entrada {$entrada->numeroEntrada}")

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('reposiciones') }}" class="hover:underline">Reposición de inventario</a> /</nav>
    @php
        $libro = $entrada->libro;
        $unidades = $entrada->cantidadRecibida === 1 ? 'ejemplar' : 'ejemplares';
        [$tono, $efecto] = match ($codigo) {
            EstadoReposicion::CONFIRMADA => ['es-confirmada', "Sumó {$entrada->cantidadRecibida} {$unidades} al inventario."],
            EstadoReposicion::ANULADA => ['es-anulada', 'Anulada: no suma nada al inventario.'],
            default => ['es-borrador', 'Borrador: todavía no suma al inventario.'],
        };
    @endphp
    <div class="mt-2">
        <x-encabezado-modulo :titulo="'Entrada '.$entrada->numeroEntrada" rotulo="Bodega · Guía de recepción" icono="truck" :nota="$efecto">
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
        </x-encabezado-modulo>
    </div>

    <article class="guia {{ $tono }}" aria-label="Datos de la entrada">
        <div class="guia-portada">
            @if ($libro->rutaPortada)
                <img src="{{ route('portadas.show', $libro->libroId) }}" alt="Portada de {{ $libro->titulo }}">
            @else
                <span aria-hidden="true"><x-heroicon-o-book-open class="size-10" /></span>
            @endif
        </div>

        <div class="min-w-0">
            <span class="guia-sello">{{ $entrada->estado->nombre }}</span>
            <p class="rotulo-modulo">Mercadería recibida</p>
            <h2 class="guia-titulo">{{ $libro->titulo }}</h2>
            <p class="mt-1"><span class="folio">ISBN {{ $libro->isbn }}</span></p>
            <dl class="signatura">
                <div><dt>Proveedor</dt><dd>{{ $entrada->proveedor->razonSocial }}</dd></div>
                <div><dt>Su documento</dt><dd>{{ $entrada->numeroDocumentoProveedor }}</dd></div>
                <div><dt>Recepción</dt><dd>{{ $entrada->fechaRecepcion->format('d/m/Y') }}</dd></div>
                <div><dt>Confirmación</dt><dd>{{ $entrada->fechaConfirmacion?->format('d/m/Y H:i') ?? 'Sin confirmar' }}</dd></div>
            </dl>
        </div>

        <dl class="guia-cuenta">
            <div><dt>Cantidad recibida</dt><dd>{{ $entrada->cantidadRecibida }}</dd></div>
            <span aria-hidden="true">×</span>
            <div><dt>Costo unitario</dt><dd>L {{ number_format($entrada->costoUnitario, 2) }}</dd></div>
            <span aria-hidden="true">=</span>
            <div class="guia-total"><dt>Costo total</dt><dd>L {{ number_format($entrada->costoTotal, 2) }}</dd></div>
            <div class="guia-estante"><dt>Hoy en estante</dt><dd>{{ $libro->existenciasFisicas }}</dd></div>
        </dl>
    </article>
@endsection
