@extends('layouts.app')

@php use App\Models\Catalogos\EstadoFactura; @endphp

@section('title', "Factura {$factura->numeroFactura}")

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('facturas') }}" class="hover:underline">Facturación</a> /</nav>
    <div class="mt-1 flex flex-wrap items-center justify-between gap-3">
        <h1 class="flex flex-wrap items-center gap-3 text-2xl font-semibold tracking-tight">
            Factura {{ $factura->numeroFactura }} <x-estado-factura :estado="$factura->estado" />
        </h1>
        <div class="flex flex-wrap gap-2">
            @if ($factura->estado->codigo === EstadoFactura::EMITIDA)
                <a href="{{ route('facturas.edit', $factura->facturaId) }}" class="boton-secundario">Corregir</a>
                <form method="POST" action="{{ route('facturas.pagar', $factura->facturaId) }}"
                      data-confirmar="¿Registrar el pago de L {{ number_format($factura->total, 2) }}? Se activarán las licencias de los libros digitales.">
                    @csrf
                    <button type="submit" class="boton-primario">Registrar pago</button>
                </form>
            @endif
            @if ($factura->estado->codigo === EstadoFactura::ANULADA)
                <form method="POST" action="{{ route('facturas.destroy', $factura->facturaId) }}"
                      data-confirmar="¿Eliminar la factura anulada {{ $factura->numeroFactura }}? Dejará de aparecer en el listado.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="boton-peligro">Eliminar</button>
                </form>
            @endif
        </div>
    </div>

    <dl class="tarjeta mt-6 grid gap-4 p-5 text-sm sm:grid-cols-2 lg:grid-cols-4">
        <div><dt class="text-stone-500">Cliente</dt><dd class="font-medium">{{ $factura->nombreCliente }}</dd></div>
        <div><dt class="text-stone-500">RTN / identidad</dt><dd class="font-medium">{{ $factura->rtnIdentidadCliente ?: 'Consumidor final' }}</dd></div>
        <div><dt class="text-stone-500">Orden</dt><dd class="font-medium"><a href="{{ route('ordenes.show', $factura->ordenVentaId) }}" class="text-bosque-800 hover:underline">{{ $factura->orden->numeroOrden }}</a></dd></div>
        <div><dt class="text-stone-500">Método de pago</dt><dd class="font-medium">{{ $factura->metodoPago->nombre }}</dd></div>
        <div><dt class="text-stone-500">Emisión</dt><dd class="font-medium">{{ $factura->fechaEmision->format('d/m/Y H:i') }}</dd></div>
        <div><dt class="text-stone-500">Pago</dt><dd class="font-medium">{{ $factura->fechaPago?->format('d/m/Y H:i') ?? '—' }}</dd></div>
        @if ($factura->fechaAnulacion)
            <div class="sm:col-span-2"><dt class="text-stone-500">Anulada el {{ $factura->fechaAnulacion->format('d/m/Y H:i') }}</dt><dd class="font-medium">{{ $factura->motivoAnulacion }}</dd></div>
        @endif
    </dl>

    <div class="tarjeta mt-6 overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <caption class="sr-only">Libros facturados</caption>
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                <tr>
                    <th scope="col" class="px-4 py-3">Libro</th>
                    <th scope="col" class="px-4 py-3">Modalidad</th>
                    <th scope="col" class="px-4 py-3 text-right">Cantidad</th>
                    <th scope="col" class="px-4 py-3 text-right">Precio</th>
                    <th scope="col" class="px-4 py-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($factura->detalles as $detalle)
                    <tr>
                        <td class="px-4 py-3">{{ $detalle->tituloLibro }}<span class="block font-mono text-xs text-stone-500">{{ $detalle->isbn }}</span></td>
                        <td class="px-4 py-3">{{ $detalle->modalidad->nombre }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $detalle->cantidad }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">L {{ number_format($detalle->precioUnitario, 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">L {{ number_format($detalle->subtotalLinea, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="text-right tabular-nums">
                <tr><td colspan="4" class="px-4 pt-3">Subtotal</td><td class="whitespace-nowrap px-4 pt-3">L {{ number_format($factura->subtotal, 2) }}</td></tr>
                <tr><td colspan="4" class="px-4">Descuento</td><td class="whitespace-nowrap px-4">− L {{ number_format($factura->descuento, 2) }}</td></tr>
                <tr><td colspan="4" class="px-4">ISV ({{ number_format($factura->tasaImpuesto, 0) }} %)</td><td class="whitespace-nowrap px-4">L {{ number_format($factura->impuesto, 2) }}</td></tr>
                <tr class="font-semibold"><td colspan="4" class="px-4 py-3">Total</td><td class="whitespace-nowrap px-4 py-3">L {{ number_format($factura->total, 2) }}</td></tr>
            </tfoot>
        </table>
    </div>

    @if ($factura->licencias->isNotEmpty())
        <section class="tarjeta mt-6 p-5">
            <h2 class="font-semibold">Licencias de lectura</h2>
            <ul class="mt-2 divide-y divide-stone-100 text-sm">
                @foreach ($factura->licencias as $licencia)
                    <li class="flex flex-wrap justify-between gap-2 py-2">
                        <span class="font-mono text-xs">{{ $licencia->codigoLicencia }}</span>
                        <span>{{ $factura->detalles->firstWhere('libroId', $licencia->libroId)?->tituloLibro }}</span>
                        <span class="font-medium">{{ $licencia->estado->nombre }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if (in_array($factura->estado->codigo, [EstadoFactura::EMITIDA, EstadoFactura::PAGADA], true))
        <section class="tarjeta mt-6 border-red-200 p-5">
            <h2 class="font-semibold text-red-800">Anular factura</h2>
            <p class="mt-1 text-sm text-stone-600">La orden quedará cancelada, se devolverán las existencias y se revocarán las licencias de lectura.</p>
            <form method="POST" action="{{ route('facturas.anular', $factura->facturaId) }}" class="mt-3 flex flex-col gap-2 sm:flex-row sm:items-start"
                  data-confirmar="¿Anular la factura {{ $factura->numeroFactura }}? Esta acción no se puede deshacer." novalidate>
                @csrf
                <div class="flex-1">
                    <label for="motivoAnulacion" class="sr-only">Motivo de anulación</label>
                    <input id="motivoAnulacion" name="motivoAnulacion" maxlength="255" required value="{{ old('motivoAnulacion') }}"
                           placeholder="Motivo de la anulación" class="campo mt-0">
                    @error('motivoAnulacion')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="boton-peligro">Anular</button>
            </form>
        </section>
    @endif
@endsection
