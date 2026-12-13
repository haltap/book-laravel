{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($seguimientos->isEmpty())
    <div class="registro-vacio">
        <x-heroicon-o-book-open class="mx-auto mb-2 size-9" aria-hidden="true" />
        <p class="font-medium">No se encontraron solicitudes con esos criterios.</p>
        <p class="mt-1 text-sm">Pruebe con otras palabras o quite algún filtro.</p>
        <button type="button" class="boton-secundario mt-4" data-list-limpiar>Limpiar filtros</button>
    </div>
@else
    <div class="registro overflow-x-auto">
        <table class="registro-tabla">
            <caption class="sr-only">Favoritos y lista de deseados</caption>
            <thead>
                <tr>
                    <th scope="col">Solicitud</th>
                    <th scope="col">Libro</th>
                    <th scope="col" class="hidden md:table-cell">Cliente</th>
                    <th scope="col">Tipo</th>
                    <th scope="col" class="hidden lg:table-cell">Registro</th>
                    <th scope="col" class="hidden sm:table-cell">Aviso</th>
                    <th scope="col"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($seguimientos as $seguimiento)
                    <tr class="{{ $seguimiento->tipo->codigo === 'FAVORITO' ? 'es-rojo' : 'es-azul' }}">
                        <td class="whitespace-nowrap"><span class="folio">{{ $seguimiento->codigoSolicitud }}</span></td>
                        <td><span class="obra"><x-portada :libro="$seguimiento->libro" mini class="w-9 shrink-0" /><span class="obra-titulo">{{ $seguimiento->libro->titulo }}</span></span></td>
                        <td class="hidden md:table-cell"><span class="quien"><x-avatar :nombre="$seguimiento->cliente->nombreCompleto" :src="$seguimiento->cliente?->urlFoto()" class="size-9 text-xs" /><span>{{ $seguimiento->cliente->nombreCompleto }}</span></span></td>
                        <td><x-tipo-seguimiento :tipo="$seguimiento->tipo" /></td>
                        <td class="hidden whitespace-nowrap lg:table-cell"><x-fecha-ficha :fecha="$seguimiento->fechaRegistro" /></td>
                        <td class="hidden sm:table-cell"><x-estado-notificacion :estado="$seguimiento->estadoNotificacion" /></td>
                        <td class="whitespace-nowrap text-right">
                            <a href="{{ route('seguimientos.show', $seguimiento->seguimientoLibroId) }}" class="ver-ficha">
                                Ver<span class="sr-only"> {{ $seguimiento->codigoSolicitud }}</span><x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<x-resultados :paginador="$seguimientos" singular="solicitud" plural="solicitudes" />
