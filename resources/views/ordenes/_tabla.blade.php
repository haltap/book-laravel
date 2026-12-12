{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($ordenes->isEmpty())
    <div class="tarjeta px-4 py-10 text-center text-stone-600">
        <p class="font-medium">No se encontraron órdenes con esos criterios.</p>
        <p class="mt-1 text-sm">Pruebe con otras palabras o quite algún filtro.</p>
        <button type="button" class="boton-secundario mt-4" data-list-limpiar>Limpiar filtros</button>
    </div>
@else
    <div class="tarjeta overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <caption class="sr-only">Órdenes de venta</caption>
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                <tr>
                    <th scope="col" class="px-4 py-3">Número</th>
                    <th scope="col" class="px-4 py-3">Cliente</th>
                    <th scope="col" class="hidden px-4 py-3 md:table-cell">Fecha</th>
                    <th scope="col" class="hidden px-4 py-3 sm:table-cell">Libros</th>
                    <th scope="col" class="px-4 py-3 text-right">Total</th>
                    <th scope="col" class="px-4 py-3">Estado</th>
                    <th scope="col" class="px-4 py-3"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($ordenes as $orden)
                    <tr class="hover:bg-stone-50">
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">{{ $orden->numeroOrden }}</td>
                        <td class="px-4 py-3">{{ $orden->cliente->nombreCompleto }}</td>
                        <td class="hidden whitespace-nowrap px-4 py-3 md:table-cell">{{ $orden->fechaOrden->format('d/m/Y') }}</td>
                        <td class="hidden px-4 py-3 sm:table-cell">{{ $orden->detalles_count }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">L {{ number_format($orden->montoTotal, 2) }}</td>
                        <td class="px-4 py-3"><x-estado-orden :estado="$orden->estado" /></td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('ordenes.show', $orden->ordenVentaId) }}" class="font-medium text-bosque-800 hover:underline">
                                Ver<span class="sr-only"> {{ $orden->numeroOrden }}</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="mt-4 flex flex-col gap-3 text-sm text-stone-600 sm:flex-row sm:items-center sm:justify-between">
    <p data-total>{{ $ordenes->total() }} {{ $ordenes->total() === 1 ? 'orden' : 'órdenes' }} en total</p>
    {{ $ordenes->onEachSide(1)->links() }}
</div>
