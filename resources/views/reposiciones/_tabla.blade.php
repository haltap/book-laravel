{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($entradas->isEmpty())
    <div class="registro-vacio">
        <x-heroicon-o-book-open class="mx-auto mb-2 size-9" aria-hidden="true" />
        <p class="font-medium">No se encontraron entradas con esos criterios.</p>
        <p class="mt-1 text-sm">Pruebe con otras palabras o quite algún filtro.</p>
        <button type="button" class="boton-secundario mt-4" data-list-limpiar>Limpiar filtros</button>
    </div>
@else
    <div class="registro overflow-x-auto">
        <table class="registro-tabla">
            <caption class="sr-only">Entradas de inventario</caption>
            <thead>
                <tr>
                    <th scope="col">Entrada</th>
                    <th scope="col">Libro</th>
                    <th scope="col" class="hidden lg:table-cell">Proveedor</th>
                    <th scope="col" class="hidden md:table-cell">Recepción</th>
                    <th scope="col" class="text-right">Cantidad</th>
                    <th scope="col" class="hidden text-right sm:table-cell">Costo total</th>
                    <th scope="col">Estado</th>
                    <th scope="col"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($entradas as $entrada)
                    <tr class="{{ ['BORRADOR' => 'es-ambar', 'CONFIRMADA' => 'es-verde', 'ANULADA' => 'es-rojo'][$entrada->estado->codigo] ?? '' }}">
                        <td class="whitespace-nowrap"><span class="folio">{{ $entrada->numeroEntrada }}</span></td>
                        <td><span class="obra"><x-portada :libro="$entrada->libro" mini class="w-9 shrink-0" /><span class="obra-titulo">{{ $entrada->libro->titulo }}</span></span></td>
                        <td class="hidden lg:table-cell">{{ $entrada->proveedor->razonSocial }}</td>
                        <td class="hidden whitespace-nowrap md:table-cell"><x-fecha-ficha :fecha="$entrada->fechaRecepcion" /></td>
                        <td class="text-right tabular-nums"><span class="conteo">+{{ $entrada->cantidadRecibida }}</span></td>
                        <td class="hidden whitespace-nowrap text-right tabular-nums sm:table-cell"><span class="importe">L {{ number_format($entrada->costoTotal, 2) }}</span></td>
                        <td><x-estado-reposicion :estado="$entrada->estado" /></td>
                        <td class="whitespace-nowrap text-right">
                            <a href="{{ route('reposiciones.show', $entrada->reposicionInventarioId) }}" class="ver-ficha">
                                Ver<span class="sr-only"> {{ $entrada->numeroEntrada }}</span><x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<x-resultados :paginador="$entradas" singular="entrada" plural="entradas" />
