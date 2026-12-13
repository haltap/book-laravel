{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($licencias->isEmpty())
    <div class="registro-vacio">
        <x-heroicon-o-book-open class="mx-auto mb-2 size-9" aria-hidden="true" />
        <p class="font-medium">No se encontraron licencias con esos criterios.</p>
        <p class="mt-1 text-sm">Pruebe con otras palabras o quite algún filtro.</p>
        <button type="button" class="boton-secundario mt-4" data-list-limpiar>Limpiar filtros</button>
    </div>
@else
    <div class="registro overflow-x-auto">
        <table class="registro-tabla">
            <caption class="sr-only">Licencias de lectura</caption>
            <thead>
                <tr>
                    <th scope="col">Licencia</th>
                    <th scope="col">Libro</th>
                    <th scope="col" class="hidden md:table-cell">Cliente</th>
                    <th scope="col" class="hidden lg:table-cell">Activación</th>
                    <th scope="col" class="hidden w-40 sm:table-cell">Avance</th>
                    <th scope="col">Estado</th>
                    <th scope="col"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($licencias as $licencia)
                    <tr class="{{ $licencia->estado->codigo === 'ACTIVA' ? 'es-verde' : 'es-rojo' }}">
                        <td class="whitespace-nowrap"><span class="folio">{{ $licencia->codigoLicencia }}</span></td>
                        <td><span class="obra"><x-portada :libro="$licencia->libro" mini class="w-9 shrink-0" /><span class="obra-titulo">{{ $licencia->libro->titulo }}</span></span></td>
                        <td class="hidden md:table-cell"><span class="quien"><x-avatar :nombre="$licencia->cliente->nombreCompleto" :src="$licencia->cliente?->urlFoto()" class="size-9 text-xs" /><span>{{ $licencia->cliente->nombreCompleto }}</span></span></td>
                        <td class="hidden whitespace-nowrap lg:table-cell"><x-fecha-ficha :fecha="$licencia->fechaActivacion" /></td>
                        <td class="hidden sm:table-cell"><x-avance-lectura :porcentaje="$licencia->porcentajeAvance" /></td>
                        <td><x-estado-licencia :estado="$licencia->estado" /></td>
                        <td class="whitespace-nowrap text-right">
                            <a href="{{ route('licencias.show', $licencia->licenciaLecturaId) }}" class="ver-ficha">
                                Ver<span class="sr-only"> {{ $licencia->codigoLicencia }}</span><x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<x-resultados :paginador="$licencias" singular="licencia" plural="licencias" />
