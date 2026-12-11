{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($registros->isEmpty())
    <div class="tarjeta px-4 py-10 text-center text-stone-600">
        <p class="font-medium">No se encontraron registros con esos criterios.</p>
        <p class="mt-1 text-sm">Cambie la búsqueda o use «Limpiar» para ver todos.</p>
    </div>
@else
    <div class="tarjeta overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <caption class="sr-only">{{ $catalogo->titulo() }}</caption>
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                <tr>
                    @foreach (array_keys($catalogo->columnas($registros->first())) as $columna)
                        <th scope="col" class="px-4 py-3">{{ $columna }}</th>
                    @endforeach
                    <th scope="col" class="px-4 py-3"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($registros as $registro)
                    <tr class="hover:bg-stone-50">
                        @foreach ($catalogo->columnas($registro) as $columna => $valor)
                            <td @class(['px-4 py-3', 'whitespace-nowrap' => in_array($columna, ['ISBN', 'Precio', 'Existencias', 'Formato'], true)])>
                                @if ($registro instanceof \App\Models\Libro && $columna === 'Título')
                                    <span class="flex items-center gap-3">
                                        <x-portada :libro="$registro" mini class="w-9 shrink-0" />
                                        <span class="font-medium text-tinta">{{ $valor }}</span>
                                    </span>
                                @else
                                    {{ $valor === null || $valor === '' ? '—' : $valor }}
                                @endif
                            </td>
                        @endforeach
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route($catalogo->clave().'.show', $registro->getKey()) }}" class="font-medium text-bosque-800 hover:underline">Ver<span class="sr-only"> {{ $catalogo->nombre($registro) }}</span></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="mt-4 flex flex-col gap-3 text-sm text-stone-600 sm:flex-row sm:items-center sm:justify-between">
    <p>{{ $registros->total() }} {{ $registros->total() === 1 ? 'registro' : 'registros' }} en total</p>
    {{ $registros->onEachSide(1)->links() }}
</div>
