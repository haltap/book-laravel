{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($seguimientos->isEmpty())
    <div class="tarjeta px-4 py-10 text-center text-stone-600">
        <p class="font-medium">No se encontraron solicitudes con esos criterios.</p>
        <p class="mt-1 text-sm">Pruebe con otras palabras o quite algún filtro.</p>
        <button type="button" class="boton-secundario mt-4" data-list-limpiar>Limpiar filtros</button>
    </div>
@else
    <div class="tarjeta overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <caption class="sr-only">Favoritos y lista de espera</caption>
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                <tr>
                    <th scope="col" class="px-4 py-3">Solicitud</th>
                    <th scope="col" class="px-4 py-3">Libro</th>
                    <th scope="col" class="hidden px-4 py-3 md:table-cell">Cliente</th>
                    <th scope="col" class="px-4 py-3">Tipo</th>
                    <th scope="col" class="hidden px-4 py-3 lg:table-cell">Registro</th>
                    <th scope="col" class="hidden px-4 py-3 sm:table-cell">Aviso</th>
                    <th scope="col" class="px-4 py-3"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($seguimientos as $seguimiento)
                    <tr class="hover:bg-stone-50">
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">{{ $seguimiento->codigoSolicitud }}</td>
                        <td class="px-4 py-3">{{ $seguimiento->libro->titulo }}</td>
                        <td class="hidden px-4 py-3 md:table-cell">{{ $seguimiento->cliente->nombreCompleto }}</td>
                        <td class="px-4 py-3"><x-tipo-seguimiento :tipo="$seguimiento->tipo" /></td>
                        <td class="hidden whitespace-nowrap px-4 py-3 lg:table-cell">{{ $seguimiento->fechaRegistro->format('d/m/Y') }}</td>
                        <td class="hidden px-4 py-3 sm:table-cell"><x-estado-notificacion :estado="$seguimiento->estadoNotificacion" /></td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('seguimientos.show', $seguimiento->seguimientoLibroId) }}" class="font-medium text-bosque-800 hover:underline">
                                Ver<span class="sr-only"> {{ $seguimiento->codigoSolicitud }}</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="mt-4 flex flex-col gap-3 text-sm text-stone-600 sm:flex-row sm:items-center sm:justify-between">
    <p data-total>{{ $seguimientos->total() }} {{ $seguimientos->total() === 1 ? 'solicitud' : 'solicitudes' }} en total</p>
    {{ $seguimientos->onEachSide(1)->links() }}
</div>
