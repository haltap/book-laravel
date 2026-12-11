@extends('layouts.app')

@section('title', "Factura {$factura->numeroFactura}")

@section('content')
    <nav class="text-sm text-stone-600 print:hidden"><a href="{{ route('estanteria.index') }}" class="hover:underline">Mi estantería</a> /</nav>
    <div class="mt-1 flex flex-wrap items-center justify-between gap-3">
        <h1 class="flex flex-wrap items-center gap-3 text-2xl font-semibold tracking-tight">Factura {{ $factura->numeroFactura }} <x-estado-factura :estado="$factura->estado" /></h1>
        <button type="button" class="boton-secundario print:hidden" data-imprimir>Imprimir o guardar en PDF</button>
    </div>
    <p class="mt-2 text-sm text-stone-600">{{ config('app.name') }} · {{ $factura->nombreCliente }} · {{ $factura->rtnIdentidadCliente ?: 'Consumidor final' }} · {{ $factura->fechaEmision->format('d/m/Y') }} · Pedido {{ $factura->orden->numeroOrden }} · {{ $factura->metodoPago->nombre }}</p>

    <div class="tarjeta mt-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <caption class="sr-only">Libros facturados</caption>
            <thead class="text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                <tr>
                    <th scope="col" class="px-4 py-3">Libro</th>
                    <th scope="col" class="px-4 py-3 text-right">Cantidad</th>
                    <th scope="col" class="px-4 py-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($factura->detalles as $detalle)
                    <tr>
                        <td class="px-4 py-3">{{ $detalle->tituloLibro }} <span class="text-stone-600">({{ $detalle->modalidad->nombre }})</span></td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $detalle->cantidad }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">L {{ number_format($detalle->subtotalLinea, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="text-right tabular-nums">
                <tr><td colspan="2" class="px-4 pt-3">Subtotal</td><td class="whitespace-nowrap px-4 pt-3">L {{ number_format($factura->subtotal, 2) }}</td></tr>
                <tr><td colspan="2" class="px-4">Descuento</td><td class="whitespace-nowrap px-4">− L {{ number_format($factura->descuento, 2) }}</td></tr>
                <tr><td colspan="2" class="px-4">ISV ({{ number_format($factura->tasaImpuesto, 0) }} %)</td><td class="whitespace-nowrap px-4">L {{ number_format($factura->impuesto, 2) }}</td></tr>
                <tr class="font-semibold"><td colspan="2" class="px-4 py-3">Total</td><td class="whitespace-nowrap px-4 py-3">L {{ number_format($factura->total, 2) }}</td></tr>
            </tfoot>
        </table>
    </div>
@endsection
