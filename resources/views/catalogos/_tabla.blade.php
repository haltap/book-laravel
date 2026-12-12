{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($registros->isEmpty())
    <div class="tarjeta px-4 py-10 text-center text-stone-600">
        <p class="font-medium">No se encontraron registros con esos criterios.</p>
        <p class="mt-1 text-sm">Pruebe con otras palabras o quite algún filtro.</p>
        <button type="button" class="boton-secundario mt-4" data-list-limpiar>Limpiar filtros</button>
    </div>
@elseif ($catalogo->clave() === 'autores')
    @include('catalogos._autores')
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
                    <tr class="odd:bg-transparent even:bg-stone-50/60 hover:bg-bosque-50">
                        @foreach ($catalogo->columnas($registro) as $columna => $valor)
                            <td @class(['px-4 py-3', 'whitespace-nowrap' => in_array($columna, ['ISBN', 'Precio', 'Existencias', 'Formato'], true)])>
                                @if ($registro instanceof \App\Models\Libro && $columna === 'Título')
                                    <span class="flex items-center gap-3">
                                        <x-portada :libro="$registro" mini class="w-9 shrink-0" />
                                        <span class="font-medium text-tinta">{{ $valor }}</span>
                                    </span>
                                @elseif ($registro instanceof \App\Models\Libro && $columna === 'Formato')
                                    @php $h = $registro->formato->permiteFisico && $registro->formato->permiteDigital ? 'Híbrido' : ($registro->formato->permiteDigital ? 'Digital' : 'Físico'); @endphp
                                    <span @class(['insignia', 'bg-bosque-700 text-white' => $h === 'Físico', 'bg-tierra-oscura text-white' => $h === 'Digital', 'border border-bosque-300 bg-bosque-100 text-bosque-800' => $h === 'Híbrido'])>{{ $h }}</span>
                                @elseif ($registro instanceof \App\Models\Libro && $columna === 'Existencias')
                                    @php
                                        $p = match (true) {
                                            ! $registro->formato->permiteFisico => ['bg-bosque-500', 'Solo digital'],
                                            $registro->existenciasFisicas === 0 => ['bg-red-700', 'Agotado'],
                                            $registro->existenciasFisicas <= \App\Models\Libro::POCAS_UNIDADES => ['bg-tierra', 'Últimas '.$registro->existenciasFisicas],
                                            default => ['bg-bosque-500', (string) $registro->existenciasFisicas],
                                        };
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 font-medium"><span class="size-2 rounded-full {{ $p[0] }}" aria-hidden="true"></span>{{ $p[1] }}</span>
                                @else
                                    {{ $valor === null || $valor === '' ? '—' : $valor }}
                                @endif
                            </td>
                        @endforeach
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <span class="inline-flex items-center gap-3">
                                <a href="{{ route($catalogo->clave().'.show', $registro->getKey()) }}" class="font-medium text-bosque-800 hover:underline">Ver<span class="sr-only"> {{ $catalogo->nombre($registro) }}</span></a>
                                @if ($registro instanceof \App\Models\Etiqueta)
                                    <a href="{{ route('etiquetas.edit', $registro->getKey()) }}" class="font-medium text-bosque-800 hover:underline">Editar<span class="sr-only"> {{ $registro->nombre }}</span></a>
                                    @if ($registro->libros_count > 0)
                                        <span class="inline-flex cursor-not-allowed items-center gap-1 text-stone-500" title="En uso por {{ $registro->libros_count }} {{ $registro->libros_count === 1 ? 'libro' : 'libros' }}: quítela de ellos para poder eliminarla"><x-heroicon-o-lock-closed class="size-4" aria-hidden="true" /><span class="text-xs">En uso</span></span>
                                    @else
                                        <form method="POST" action="{{ route('etiquetas.destroy', $registro->getKey()) }}" data-confirmar="¿Eliminar «{{ $registro->nombre }}»?" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-red-700 hover:underline">Eliminar<span class="sr-only"> {{ $registro->nombre }}</span></button>
                                        </form>
                                    @endif
                                @endif
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="mt-4 flex flex-col gap-3 text-sm text-stone-600 sm:flex-row sm:items-center sm:justify-between">
    <p data-total>{{ $registros->total() }} {{ $registros->total() === 1 ? 'registro' : 'registros' }} en total</p>
    {{ $registros->onEachSide(1)->links() }}
</div>
