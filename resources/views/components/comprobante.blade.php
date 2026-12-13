{{-- La factura como documento de la librería: la misma hoja para la administración, el cliente y la impresión. --}}
@props(['factura', 'enlaceOrden' => null])
@php
    use App\Models\Catalogos\EstadoFactura;
    use App\Models\Catalogos\ModalidadLibro;

    $estado = $factura->estado->codigo;
    $sello = match ($estado) {
        EstadoFactura::PAGADA => 'Pagada',
        EstadoFactura::ANULADA => 'Anulada',
        default => 'Pendiente de pago',
    };
    $conDigital = $factura->detalles->contains(fn ($d) => $d->modalidad->codigo === ModalidadLibro::DIGITAL);
    $ejemplares = $factura->detalles->sum('cantidad');
    $lempiras = fn ($monto) => 'L '.number_format((float) $monto, 2);
@endphp
<article class="comprobante" aria-label="Factura {{ $factura->numeroFactura }}">
    <header class="comprobante-cabecera">
        <div class="flex items-center gap-3">
            <img src="{{ asset('img/logo.png') }}" alt="" width="52" height="52" class="rounded-lg">
            <div>
                <p class="comprobante-marca">B<i>·</i>O<i>·</i>O<i>·</i>K</p>
                <p class="comprobante-lema">Librería y biblioteca · Choluteca, Honduras</p>
            </div>
        </div>
        <div class="text-right">
            <p class="comprobante-rotulo">Factura</p>
            <p class="comprobante-numero">{{ $factura->numeroFactura }}</p>
        </div>
        <div class="comprobante-lomos" aria-hidden="true">
            @foreach ([[14,30,'#D9A066'],[9,40,'#A7C957'],[18,34,'#E9DFC4'],[9,26,'#B85C3E'],[13,42,'#6A994E'],[11,32,'#F2E8CF'],[16,37,'#8C6248'],[8,29,'#D9A066'],[20,40,'#BC4B32'],[10,33,'#A7C957'],[13,25,'#E9DFC4'],[15,38,'#6A994E']] as [$ancho, $alto, $color])
                <span style="width:{{ $ancho }}px;height:{{ $alto }}px;background:{{ $color }}"></span>
            @endforeach
        </div>
    </header>
    <div class="comprobante-repisa" aria-hidden="true"></div>

    <div class="comprobante-cuerpo">
        <div class="flex flex-wrap items-start justify-between gap-x-6 gap-y-4">
            <div>
                <p class="comprobante-etiqueta">Facturado a</p>
                <p class="comprobante-cliente">{{ $factura->nombreCliente }}</p>
                <p class="text-sm">RTN / identidad: {{ $factura->rtnIdentidadCliente ?: 'Consumidor final' }}</p>
            </div>
            <p @class(['comprobante-sello', 'es-pagada' => $estado === EstadoFactura::PAGADA])>{{ $sello }}</p>
        </div>

        <dl class="comprobante-datos">
            <div><dt>Emisión</dt><dd>{{ $factura->fechaEmision->format('d/m/Y H:i') }}</dd></div>
            <div><dt>Pedido</dt><dd>@if ($enlaceOrden)<a href="{{ $enlaceOrden }}" class="underline">{{ $factura->orden->numeroOrden }}</a>@else{{ $factura->orden->numeroOrden }}@endif</dd></div>
            <div><dt>Método de pago</dt><dd>{{ $factura->metodoPago->nombre }}</dd></div>
            <div><dt>Pagada el</dt><dd>{{ $factura->fechaPago?->format('d/m/Y H:i') ?? '—' }}</dd></div>
        </dl>

        @if ($factura->fechaAnulacion)
            <p class="comprobante-nota"><strong>Anulada el {{ $factura->fechaAnulacion->format('d/m/Y H:i') }}.</strong> {{ $factura->motivoAnulacion }}</p>
        @endif

        <table class="comprobante-lineas">
            <caption class="sr-only">Libros facturados</caption>
            <thead>
                <tr><th scope="col">Libro</th><th scope="col">Cant.</th><th scope="col" class="max-sm:sr-only">Precio</th><th scope="col">Importe</th></tr>
            </thead>
            <tbody>
                @foreach ($factura->detalles as $detalle)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                @if ($detalle->libro)<x-portada :libro="$detalle->libro" mini detalle class="w-11 shrink-0 max-sm:hidden" />@endif
                                <div>
                                    <p class="comprobante-titulo">{{ $detalle->tituloLibro }}</p>
                                    <p class="comprobante-isbn">ISBN {{ $detalle->isbn }} · {{ $detalle->modalidad->nombre }}</p>
                                </div>
                            </div>
                        </td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td class="max-sm:sr-only">{{ $lempiras($detalle->precioUnitario) }}</td>
                        <td>{{ $lempiras($detalle->subtotalLinea) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="comprobante-cierre">
            <div class="comprobante-gracias">
                <p class="comprobante-florete" aria-hidden="true">&#10086;</p>
                <p class="comprobante-frase">Gracias por leer con nosotros.</p>
                <p>{{ $ejemplares }} {{ $ejemplares === 1 ? 'ejemplar' : 'ejemplares' }} en esta compra.@if ($conDigital && $estado === EstadoFactura::PAGADA) Las ediciones digitales se leen en la Biblioteca de la cuenta.@endif</p>
                <div class="comprobante-barras" aria-hidden="true">
                    @foreach (str_split(str_replace('-', '', $factura->numeroFactura).'3121') as $cifra)
                        <span style="width:{{ 1 + ((int) $cifra % 3) }}px"></span>
                    @endforeach
                </div>
            </div>
            <dl class="comprobante-totales">
                <div><dt>Subtotal</dt><dd>{{ $lempiras($factura->subtotal) }}</dd></div>
                <div><dt>Descuento</dt><dd>− {{ $lempiras($factura->descuento) }}</dd></div>
                <div><dt>ISV ({{ number_format($factura->tasaImpuesto, 0) }} %)</dt><dd>{{ $lempiras($factura->impuesto) }}</dd></div>
                <div class="es-total"><dt>Total</dt><dd>{{ $lempiras($factura->total) }}</dd></div>
                @if ($factura->montoRecibido !== null)
                    <div><dt>Efectivo recibido</dt><dd>{{ $lempiras($factura->montoRecibido) }}</dd></div>
                    <div><dt>Cambio entregado</dt><dd>{{ $lempiras($factura->montoRecibido - $factura->total) }}</dd></div>
                @endif
            </dl>
        </div>
    </div>
</article>
