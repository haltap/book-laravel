@extends('layouts.app')

@section('title', "Orden {$orden->numeroOrden}")

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('ordenes') }}" class="hover:underline">Órdenes de venta</a> /</nav>
    <div class="mt-1 flex flex-wrap items-center justify-between gap-3">
        <h1 class="flex items-center gap-3 text-2xl font-semibold tracking-tight">
            Orden {{ $orden->numeroOrden }} <x-estado-orden :estado="$orden->estado" />
        </h1>
        <div class="flex flex-wrap gap-2">
            @if ($orden->estado->codigo === \App\Models\Catalogos\EstadoOrden::PENDIENTE)
                <a href="{{ route('ordenes.edit', $orden->ordenVentaId) }}" class="boton-secundario">Editar</a>
            @endif
            @if ($orden->estado->codigo === \App\Models\Catalogos\EstadoOrden::CONFIRMADA)
                <a href="{{ route('facturas.create', ['orden' => $orden->ordenVentaId]) }}" class="boton-primario">Emitir factura</a>
            @endif
            @foreach ($acciones as $estado => $texto)
                <form method="POST" action="{{ route('ordenes.estado', $orden->ordenVentaId) }}"
                      @if ($estado === \App\Models\Catalogos\EstadoOrden::CANCELADA) data-confirmar="¿Cancelar la orden {{ $orden->numeroOrden }}? Las existencias descontadas se devolverán." @endif>
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="{{ $estado }}">
                    <button type="submit" class="{{ $estado === \App\Models\Catalogos\EstadoOrden::CANCELADA ? 'boton-peligro' : 'boton-primario' }}">{{ $texto }}</button>
                </form>
            @endforeach
            @if (in_array($orden->estado->codigo, [\App\Models\Catalogos\EstadoOrden::PENDIENTE, \App\Models\Catalogos\EstadoOrden::CANCELADA], true))
                <form method="POST" action="{{ route('ordenes.destroy', $orden->ordenVentaId) }}"
                      data-confirmar="¿Eliminar la orden {{ $orden->numeroOrden }}? Dejará de aparecer en el listado.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="boton-peligro">Eliminar</button>
                </form>
            @endif
        </div>
    </div>

    <dl class="tarjeta mt-6 grid gap-4 p-5 text-sm sm:grid-cols-2 lg:grid-cols-4">
        <div><dt class="text-stone-500">Cliente</dt><dd class="font-medium">{{ $orden->cliente->nombreCompleto }}</dd></div>
        <div><dt class="text-stone-500">Fecha</dt><dd class="font-medium">{{ $orden->fechaOrden->format('d/m/Y H:i') }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-stone-500">Dirección de envío</dt><dd class="font-medium">{{ $orden->direccionEnvio ?: '—' }}</dd></div>
    </dl>

    <div class="tarjeta mt-6 overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <caption class="sr-only">Libros de la orden</caption>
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
                @foreach ($orden->detalles as $detalle)
                    <tr>
                        <td class="px-4 py-3">{{ $detalle->libro->titulo }}<span class="block font-mono text-xs text-stone-500">{{ $detalle->libro->isbn }}</span></td>
                        <td class="px-4 py-3">{{ $detalle->modalidad->nombre }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $detalle->cantidad }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">L {{ number_format($detalle->precioUnitario, 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">L {{ number_format($detalle->subtotalLinea, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="font-semibold">
                    <td colspan="4" class="px-4 py-3 text-right">Total</td>
                    <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">L {{ number_format($orden->montoTotal, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    @if ($orden->facturas->isNotEmpty())
        <section class="tarjeta mt-6 p-5">
            <h2 class="font-semibold">Facturas</h2>
            <ul class="mt-2 divide-y divide-stone-100 text-sm">
                @foreach ($orden->facturas as $factura)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-2">
                        <a href="{{ route('facturas.show', $factura->facturaId) }}" class="font-mono text-xs text-bosque-800 hover:underline">{{ $factura->numeroFactura }}</a>
                        <span class="tabular-nums">L {{ number_format($factura->total, 2) }}</span>
                        <x-estado-factura :estado="$factura->estado" />
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection
