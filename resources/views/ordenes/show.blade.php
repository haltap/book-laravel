@extends('layouts.app')

@section('title', "Orden {$orden->numeroOrden}")

@php
    use App\Models\Catalogos\EstadoOrden;

    $codigo = $orden->estado->codigo;
    $anulada = $codigo === EstadoOrden::CANCELADA;
    $recorrido = [
        EstadoOrden::PENDIENTE => ['Pedido', 'heroicon-o-shopping-bag'],
        EstadoOrden::CONFIRMADA => ['Confirmada', 'heroicon-o-hand-thumb-up'],
        EstadoOrden::FACTURADA => ['Facturada', 'heroicon-o-receipt-percent'],
        EstadoOrden::ENVIADA => ['En camino', 'heroicon-o-truck'],
        EstadoOrden::ENTREGADA => ['Entregada', 'heroicon-o-home'],
    ];
    $paso = array_search($codigo, array_keys($recorrido), true);
    $unidades = $orden->detalles->sum('cantidad');
@endphp

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('ordenes') }}" class="hover:underline">Órdenes de venta</a> /</nav>
    <div class="mt-1 flex flex-wrap items-center justify-between gap-3">
        <h1 class="flex flex-wrap items-center gap-3 text-2xl font-semibold tracking-tight">
            Orden {{ $orden->numeroOrden }} <x-estado-orden :estado="$orden->estado" />
        </h1>
        <div class="flex flex-wrap gap-2">
            @if ($codigo === EstadoOrden::PENDIENTE)
                <a href="{{ route('ordenes.edit', $orden->ordenVentaId) }}" class="boton-secundario">Editar</a>
            @endif
            @if ($codigo === EstadoOrden::CONFIRMADA)
                <a href="{{ route('facturas.create', ['orden' => $orden->ordenVentaId]) }}" class="boton-primario">Emitir factura</a>
            @endif
            @foreach ($acciones as $estado => $texto)
                <form method="POST" action="{{ route('ordenes.estado', $orden->ordenVentaId) }}"
                      @if ($estado === EstadoOrden::CANCELADA) data-confirmar="¿Cancelar la orden {{ $orden->numeroOrden }}? Las existencias descontadas se devolverán." @endif>
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="{{ $estado }}">
                    <button type="submit" class="{{ $estado === EstadoOrden::CANCELADA ? 'boton-peligro' : 'boton-primario' }}">{{ $texto }}</button>
                </form>
            @endforeach
            <x-eliminar-venta :ruta="route('ordenes.destroy', $orden->ordenVentaId)" :numero="$orden->numeroOrden" pregunta="Eliminar la orden"
                consecuencia="Se eliminan también sus facturas, los ejemplares vuelven al inventario y el cliente pierde el acceso a los libros digitales de esta compra." />
        </div>
    </div>

    @if ($anulada)
        <p class="recorrido-anulado"><x-heroicon-o-x-circle class="size-5" aria-hidden="true" />Esta orden se canceló: no sigue el recorrido de entrega.</p>
    @else
        <ol class="recorrido" aria-label="Avance de la orden">
            @foreach ($recorrido as $clave => [$texto, $icono])
                @php $i = $loop->index; @endphp
                <li @class(['hecho' => $i < $paso, 'actual' => $i === $paso]) @if ($i === $paso) aria-current="step" @endif>
                    <span class="recorrido-sello"><x-dynamic-component :component="$icono" class="size-5" aria-hidden="true" /></span>
                    <span>{{ $texto }}@if ($i < $paso)<span class="sr-only"> (completado)</span>@endif</span>
                </li>
            @endforeach
        </ol>
    @endif

    <div class="mt-6 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_22rem]">
        <section aria-labelledby="t-paquete">
            <h2 id="t-paquete" class="paquete-titulo"><span>Contenido del paquete</span><small>{{ $unidades }} {{ $unidades === 1 ? 'ejemplar' : 'ejemplares' }}</small></h2>
            <ul>
                @foreach ($orden->detalles as $detalle)
                    <li class="pieza">
                        <div @class(['pieza-pila', 'pieza-pila-varias' => $detalle->cantidad > 1, 'pieza-pila-muchas' => $detalle->cantidad > 2])>
                            <x-portada :libro="$detalle->libro" mini class="w-full" />
                            <span class="pieza-cantidad" aria-hidden="true">×{{ $detalle->cantidad }}</span>
                        </div>
                        <div class="min-w-0">
                            <p class="pieza-titulo">{{ $detalle->libro->titulo }}</p>
                            @if ($detalle->libro->autores->isNotEmpty())<p class="pieza-autor">{{ $detalle->libro->autores->pluck('nombreCompleto')->join(', ') }}</p>@endif
                            <p class="pieza-isbn">ISBN {{ $detalle->libro->isbn }}</p>
                            <p class="pieza-modalidad">{{ $detalle->modalidad->nombre }}</p>
                        </div>
                        <p class="pieza-importe">
                            <span><span class="sr-only">Cantidad: </span>{{ $detalle->cantidad }} × L {{ number_format($detalle->precioUnitario, 2) }}</span>
                            <b>L {{ number_format($detalle->subtotalLinea, 2) }}</b>
                        </p>
                    </li>
                @endforeach
            </ul>
            <p class="paquete-total"><span>Total</span><b>L {{ number_format($orden->montoTotal, 2) }}</b></p>

            @if ($orden->facturas->isNotEmpty())
                <h2 class="paquete-titulo mt-8"><span>Facturas</span></h2>
                <ul class="mt-3 grid gap-3 sm:grid-cols-2">
                    @foreach ($orden->facturas as $factura)
                        <li class="talon">
                            <a href="{{ route('facturas.show', $factura->facturaId) }}" class="font-mono text-xs hover:underline">{{ $factura->numeroFactura }}</a>
                            <x-estado-factura :estado="$factura->estado" />
                            <b class="tabular-nums">L {{ number_format($factura->total, 2) }}</b>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <aside class="envio" aria-label="Datos de envío">
            <p class="envio-remite"><span>B.O.O.K.</span><span>Guía de envío</span></p>
            <dl>
                <div><dt>Para</dt><dd class="envio-nombre">{{ $orden->cliente->nombreCompleto }}</dd></div>
                <div><dt>Dirección de envío</dt><dd>{{ $orden->direccionEnvio ?: '—' }}</dd></div>
                @if ($orden->cliente->telefono)<div><dt>Teléfono</dt><dd>{{ $orden->cliente->telefono }}</dd></div>@endif
                <div><dt>Fecha del pedido</dt><dd>{{ $orden->fechaOrden->format('d/m/Y H:i') }}</dd></div>
            </dl>
            <span class="envio-barras" aria-hidden="true">
                @foreach (str_split(md5($orden->numeroOrden)) as $c)<i style="width: {{ (hexdec($c) % 4) + 1 }}px"></i>@endforeach
            </span>
            <p class="envio-numero">{{ $orden->numeroOrden }}</p>
        </aside>
    </div>
@endsection
