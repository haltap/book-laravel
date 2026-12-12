{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($facturas->isEmpty())
    <div class="tarjeta px-4 py-10 text-center text-stone-600">
        <p class="font-medium">No se encontraron facturas con esos criterios.</p>
        <p class="mt-1 text-sm">Pruebe con otras palabras o quite algún filtro.</p>
        <button type="button" class="boton-secundario mt-4" data-list-limpiar>Limpiar filtros</button>
    </div>
@else
    <div class="tarjeta overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <caption class="sr-only">Facturas</caption>
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                <tr>
                    <th scope="col" class="px-4 py-3">Número</th>
                    <th scope="col" class="px-4 py-3">Cliente</th>
                    <th scope="col" class="hidden px-4 py-3 lg:table-cell">Orden</th>
                    <th scope="col" class="hidden px-4 py-3 md:table-cell">Emisión</th>
                    <th scope="col" class="hidden px-4 py-3 sm:table-cell">Pago</th>
                    <th scope="col" class="px-4 py-3 text-right">Total</th>
                    <th scope="col" class="px-4 py-3">Estado</th>
                    <th scope="col" class="px-4 py-3"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($facturas as $factura)
                    <tr class="hover:bg-stone-50">
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">{{ $factura->numeroFactura }}</td>
                        <td class="px-4 py-3">{{ $factura->nombreCliente }}</td>
                        <td class="hidden whitespace-nowrap px-4 py-3 font-mono text-xs lg:table-cell">{{ $factura->orden->numeroOrden }}</td>
                        <td class="hidden whitespace-nowrap px-4 py-3 md:table-cell">{{ $factura->fechaEmision->format('d/m/Y') }}</td>
                        <td class="hidden px-4 py-3 sm:table-cell">{{ $factura->metodoPago->nombre }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">L {{ number_format($factura->total, 2) }}</td>
                        <td class="px-4 py-3"><x-estado-factura :estado="$factura->estado" /></td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('facturas.show', $factura->facturaId) }}" class="font-medium text-bosque-800 hover:underline">
                                Ver<span class="sr-only"> {{ $factura->numeroFactura }}</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="mt-4 flex flex-col gap-3 text-sm text-stone-600 sm:flex-row sm:items-center sm:justify-between">
    <p data-total>{{ $facturas->total() }} {{ $facturas->total() === 1 ? 'factura' : 'facturas' }} en total</p>
    {{ $facturas->onEachSide(1)->links() }}
</div>
