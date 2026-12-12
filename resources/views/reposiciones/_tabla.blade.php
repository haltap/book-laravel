{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($entradas->isEmpty())
    <div class="tarjeta px-4 py-10 text-center text-stone-600">
        <p class="font-medium">No se encontraron entradas con esos criterios.</p>
        <p class="mt-1 text-sm">Pruebe con otras palabras o quite algún filtro.</p>
        <button type="button" class="boton-secundario mt-4" data-list-limpiar>Limpiar filtros</button>
    </div>
@else
    <div class="tarjeta overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <caption class="sr-only">Entradas de inventario</caption>
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                <tr>
                    <th scope="col" class="px-4 py-3">Entrada</th>
                    <th scope="col" class="px-4 py-3">Libro</th>
                    <th scope="col" class="hidden px-4 py-3 lg:table-cell">Proveedor</th>
                    <th scope="col" class="hidden px-4 py-3 md:table-cell">Recepción</th>
                    <th scope="col" class="px-4 py-3 text-right">Cantidad</th>
                    <th scope="col" class="hidden px-4 py-3 text-right sm:table-cell">Costo total</th>
                    <th scope="col" class="px-4 py-3">Estado</th>
                    <th scope="col" class="px-4 py-3"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($entradas as $entrada)
                    <tr class="hover:bg-stone-50">
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">{{ $entrada->numeroEntrada }}</td>
                        <td class="px-4 py-3">{{ $entrada->libro->titulo }}</td>
                        <td class="hidden px-4 py-3 lg:table-cell">{{ $entrada->proveedor->razonSocial }}</td>
                        <td class="hidden whitespace-nowrap px-4 py-3 md:table-cell">{{ $entrada->fechaRecepcion->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $entrada->cantidadRecibida }}</td>
                        <td class="hidden whitespace-nowrap px-4 py-3 text-right tabular-nums sm:table-cell">L {{ number_format($entrada->costoTotal, 2) }}</td>
                        <td class="px-4 py-3"><x-estado-reposicion :estado="$entrada->estado" /></td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('reposiciones.show', $entrada->reposicionInventarioId) }}" class="font-medium text-bosque-800 hover:underline">
                                Ver<span class="sr-only"> {{ $entrada->numeroEntrada }}</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="mt-4 flex flex-col gap-3 text-sm text-stone-600 sm:flex-row sm:items-center sm:justify-between">
    <p data-total>{{ $entradas->total() }} {{ $entradas->total() === 1 ? 'entrada' : 'entradas' }} en total</p>
    {{ $entradas->onEachSide(1)->links() }}
</div>
