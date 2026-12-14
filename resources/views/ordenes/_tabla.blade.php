{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($ordenes->isEmpty())
    <div class="registro-vacio">
        <x-heroicon-o-book-open class="mx-auto mb-2 size-9" aria-hidden="true" />
        <p class="font-medium">No se encontraron órdenes con esos criterios.</p>
        <p class="mt-1 text-sm">Pruebe con otras palabras o quite algún filtro.</p>
        <button type="button" class="boton-secundario mt-4" data-list-limpiar>Limpiar filtros</button>
    </div>
@else
    <div class="registro overflow-x-auto">
        <table class="registro-tabla">
            <caption class="sr-only">Órdenes de venta</caption>
            <thead>
                <tr>
                    <th scope="col">Número</th>
                    <th scope="col">Cliente</th>
                    <th scope="col" class="hidden md:table-cell">Fecha</th>
                    <th scope="col" class="hidden sm:table-cell">Libros</th>
                    <th scope="col" class="text-right">Total</th>
                    <th scope="col">Estado</th>
                    <th scope="col"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ordenes as $orden)
                    <tr class="{{ ['PENDIENTE' => 'es-ambar', 'CONFIRMADA' => 'es-azul', 'FACTURADA' => 'es-violeta', 'ENVIADA' => 'es-verde', 'ENTREGADA' => 'es-verde', 'CANCELADA' => 'es-rojo'][$orden->estado->codigo] ?? '' }}">
                        <td class="whitespace-nowrap"><span class="folio">{{ $orden->numeroOrden }}</span></td>
                        <td><span class="quien"><x-avatar :nombre="$orden->cliente->nombreCompleto" :src="$orden->cliente?->urlFoto()" class="size-9 text-xs" /><span>{{ $orden->cliente->nombreCompleto }}</span></span></td>
                        <td class="hidden whitespace-nowrap md:table-cell"><x-fecha-ficha :fecha="$orden->fechaOrden" /></td>
                        <td class="hidden sm:table-cell"><span class="conteo"><x-heroicon-o-book-open class="size-4" aria-hidden="true" />{{ $orden->detalles_count }}</span></td>
                        <td class="whitespace-nowrap text-right tabular-nums"><span class="importe">L {{ number_format($orden->montoTotal, 2) }}</span></td>
                        <td><x-estado-orden :estado="$orden->estado" /></td>
                        <td class="whitespace-nowrap text-right">
                            <a href="{{ route('ordenes.show', $orden->ordenVentaId) }}" class="ver-ficha">
                                Ver<span class="sr-only"> {{ $orden->numeroOrden }}</span><x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
                            </a>
                            <x-eliminar-venta :ruta="route('ordenes.destroy', $orden->ordenVentaId)" :numero="$orden->numeroOrden" pregunta="Eliminar la orden"
                consecuencia="Se eliminan también sus facturas, los ejemplares vuelven al inventario y el cliente pierde el acceso a los libros digitales de esta compra." compacto />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<x-resultados :paginador="$ordenes" singular="orden" plural="órdenes" />
