{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($licencias->isEmpty())
    <div class="tarjeta px-4 py-10 text-center text-stone-600">
        <p class="font-medium">No se encontraron licencias con esos criterios.</p>
        <p class="mt-1 text-sm">Pruebe con otras palabras o quite algún filtro.</p>
        <button type="button" class="boton-secundario mt-4" data-list-limpiar>Limpiar filtros</button>
    </div>
@else
    <div class="tarjeta overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <caption class="sr-only">Licencias de lectura</caption>
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                <tr>
                    <th scope="col" class="px-4 py-3">Licencia</th>
                    <th scope="col" class="px-4 py-3">Libro</th>
                    <th scope="col" class="hidden px-4 py-3 md:table-cell">Cliente</th>
                    <th scope="col" class="hidden px-4 py-3 lg:table-cell">Activación</th>
                    <th scope="col" class="hidden w-40 px-4 py-3 sm:table-cell">Avance</th>
                    <th scope="col" class="px-4 py-3">Estado</th>
                    <th scope="col" class="px-4 py-3"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($licencias as $licencia)
                    <tr class="hover:bg-stone-50">
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs">{{ $licencia->codigoLicencia }}</td>
                        <td class="px-4 py-3">{{ $licencia->libro->titulo }}</td>
                        <td class="hidden px-4 py-3 md:table-cell">{{ $licencia->cliente->nombreCompleto }}</td>
                        <td class="hidden whitespace-nowrap px-4 py-3 lg:table-cell">{{ $licencia->fechaActivacion->format('d/m/Y') }}</td>
                        <td class="hidden px-4 py-3 sm:table-cell"><x-avance-lectura :porcentaje="$licencia->porcentajeAvance" /></td>
                        <td class="px-4 py-3"><x-estado-licencia :estado="$licencia->estado" /></td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('licencias.show', $licencia->licenciaLecturaId) }}" class="font-medium text-bosque-800 hover:underline">
                                Ver<span class="sr-only"> {{ $licencia->codigoLicencia }}</span>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="mt-4 flex flex-col gap-3 text-sm text-stone-600 sm:flex-row sm:items-center sm:justify-between">
    <p data-total>{{ $licencias->total() }} {{ $licencias->total() === 1 ? 'licencia' : 'licencias' }} en total</p>
    {{ $licencias->onEachSide(1)->links() }}
</div>
