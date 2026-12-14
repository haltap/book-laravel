{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($facturas->isEmpty())
    <div class="registro-vacio">
        <x-heroicon-o-book-open class="mx-auto mb-2 size-9" aria-hidden="true" />
        <p class="font-medium">No se encontraron facturas con esos criterios.</p>
        <p class="mt-1 text-sm">Pruebe con otras palabras o quite algún filtro.</p>
        <button type="button" class="boton-secundario mt-4" data-list-limpiar>Limpiar filtros</button>
    </div>
@else
    <div class="registro overflow-x-auto">
        <table class="registro-tabla">
            <caption class="sr-only">Facturas</caption>
            <thead>
                <tr>
                    <th scope="col">Número</th>
                    <th scope="col">Cliente</th>
                    <th scope="col" class="hidden lg:table-cell">Orden</th>
                    <th scope="col" class="hidden md:table-cell">Emisión</th>
                    <th scope="col" class="hidden sm:table-cell">Pago</th>
                    <th scope="col" class="text-right">Total</th>
                    <th scope="col">Estado</th>
                    <th scope="col"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($facturas as $factura)
                    <tr class="{{ ['EMITIDA' => 'es-azul', 'PAGADA' => 'es-verde', 'ANULADA' => 'es-rojo'][$factura->estado->codigo] ?? '' }}">
                        <td class="whitespace-nowrap"><span class="folio">{{ $factura->numeroFactura }}</span></td>
                        <td><span class="quien"><x-avatar :nombre="$factura->nombreCliente" :src="$factura->orden->cliente?->urlFoto()" class="size-9 text-xs" /><span>{{ $factura->nombreCliente }}</span></span></td>
                        <td class="hidden whitespace-nowrap font-mono text-xs lg:table-cell">{{ $factura->orden->numeroOrden }}</td>
                        <td class="hidden whitespace-nowrap md:table-cell"><x-fecha-ficha :fecha="$factura->fechaEmision" /></td>
                        <td class="hidden sm:table-cell">{{ $factura->metodoPago->nombre }}</td>
                        <td class="whitespace-nowrap text-right tabular-nums"><span class="importe">L {{ number_format($factura->total, 2) }}</span></td>
                        <td><x-estado-factura :estado="$factura->estado" /></td>
                        <td class="whitespace-nowrap text-right">
                            <a href="{{ route('facturas.show', $factura->facturaId) }}" class="ver-ficha">
                                Ver<span class="sr-only"> {{ $factura->numeroFactura }}</span><x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
                            </a>
                            <x-eliminar-venta :ruta="route('facturas.destroy', $factura->facturaId)" :numero="$factura->numeroFactura" pregunta="Eliminar la factura"
                :consecuencia="$factura->estado->codigo === 'ANULADA' ? 'Dejará de aparecer en el listado.' : 'Su orden quedará cancelada, los ejemplares vuelven al inventario y el cliente pierde el acceso a los libros digitales de esta compra.'" compacto />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<x-resultados :paginador="$facturas" singular="factura" plural="facturas" />
