{{-- Parcial que se reemplaza por AJAX: tabla, estado vacío, total y paginación. --}}
@if ($registros->isEmpty())
    <div class="tarjeta grid justify-items-center gap-3 px-4 py-12 text-center">
        <span class="relative grid size-24 place-items-center rounded-full bg-bosque-100 text-bosque-700">
            <x-heroicon-o-book-open class="size-11" aria-hidden="true" />
            <span class="absolute -bottom-1 -right-1 grid size-10 place-items-center rounded-full border-4 border-white bg-bosque-300 text-bosque-950"><x-heroicon-o-magnifying-glass class="size-5" aria-hidden="true" /></span>
        </span>
        <p class="text-lg font-semibold">No se encontraron registros con esos criterios.</p>
        <p class="max-w-sm text-sm text-stone-600">Pruebe con otras palabras o quite algún filtro.</p>
        <div class="mt-1 flex flex-wrap justify-center gap-2">
            <button type="button" class="boton-secundario" data-list-limpiar>Limpiar filtros</button>
            <a href="{{ route($catalogo->clave().'.create') }}" class="boton-primario"><x-heroicon-o-plus class="size-4" aria-hidden="true" />Agregar {{ $catalogo->singular() }}</a>
        </div>
    </div>
@elseif ($catalogo->clave() === 'autores')
    @include('catalogos._autores')
@elseif (in_array($catalogo->clave(), ['categorias', 'etiquetas'], true))
    @include('catalogos._tarjetas')
@else
    @php
        $clave = $catalogo->clave();
        match ($clave) {
            'clientes' => $registros->getCollection()->load('usuario')->loadCount(['ordenes', 'licencias'])->loadMax('ordenes as ultimoPedido', 'fechaOrden'),
            'proveedores' => $registros->getCollection()->loadCount('reposiciones')->loadMax('reposiciones as ultimaEntrada', 'fechaRecepcion'),
            default => null,
        };
        $encabezados = match ($clave) {
            'clientes' => ['Cliente', 'Contacto', 'Pedidos', 'Digitales', 'Último pedido', 'Estado'],
            'proveedores' => ['Proveedor', 'Contacto', 'RTN', 'Entradas', 'Última entrada', 'Estado'],
            default => ['Libro', 'Categoría', 'Formato', 'Precio', 'Existencias'],
        };
        $fecha = fn ($valor) => $valor ? \Illuminate\Support\Carbon::parse($valor)->format('d/m/Y') : '—';
    @endphp
    <div class="tarjeta overflow-x-auto">
        <table class="tabla-fichas min-w-full divide-y divide-stone-200 text-sm">
            <caption class="sr-only">{{ $catalogo->titulo() }}</caption>
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-600">
                <tr>
                    @foreach ($encabezados as $encabezado)
                        <th scope="col" class="px-4 py-3">{{ $encabezado }}</th>
                    @endforeach
                    <th scope="col" class="w-px px-4 py-3"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($registros as $registro)
                    <tr class="fila">
                        @if ($clave === 'libros')
                            @php
                                $formato = $registro->formato->permiteFisico && $registro->formato->permiteDigital ? 'Híbrido' : ($registro->formato->permiteDigital ? 'Digital' : 'Físico');
                                [$tono, $texto] = match (true) {
                                    ! $registro->formato->permiteFisico => ['neutro', 'Solo digital'],
                                    $registro->existenciasFisicas === 0 => ['mal', 'Agotado'],
                                    $registro->existenciasFisicas <= \App\Models\Libro::POCAS_UNIDADES => ['aviso', 'Últimas '.$registro->existenciasFisicas],
                                    default => ['ok', $registro->existenciasFisicas.' disponibles'],
                                };
                            @endphp
                            <td data-rotulo="Libro" class="px-4 py-3">
                                <span class="flex items-center gap-3">
                                    <x-portada :libro="$registro" mini class="w-11 shrink-0" />
                                    <span class="min-w-0">
                                        <a href="{{ route('libros.show', $registro->libroId) }}" class="block font-semibold text-tinta hover:underline">{{ $registro->titulo }}</a>
                                        <span class="block text-xs text-stone-600">{{ $registro->autores->pluck('nombreCompleto')->join(', ') ?: 'Sin autor' }}</span>
                                        <span class="codigo mt-1">{{ $registro->isbn }}</span>
                                    </span>
                                </span>
                            </td>
                            <td data-rotulo="Categoría" class="px-4 py-3">{{ $registro->categoria->nombre }}</td>
                            <td data-rotulo="Formato" class="whitespace-nowrap px-4 py-3">
                                <span @class(['insignia', 'bg-bosque-700 text-white' => $formato === 'Físico', 'bg-tierra-oscura text-white' => $formato === 'Digital', 'border border-bosque-300 bg-bosque-100 text-bosque-800' => $formato === 'Híbrido'])>{{ $formato }}</span>
                            </td>
                            <td data-rotulo="Precio" class="whitespace-nowrap px-4 py-3 font-semibold tabular-nums">L {{ number_format((float) $registro->precioVenta, 2) }}</td>
                            <td data-rotulo="Existencias" class="whitespace-nowrap px-4 py-3"><span class="pildora pildora-{{ $tono }} tabular-nums">{{ $texto }}</span></td>
                        @else
                            @php $nombre = $catalogo->nombre($registro); @endphp
                            <td data-rotulo="{{ $encabezados[0] }}" class="px-4 py-3">
                                <span class="flex items-center gap-3">
                                    <x-avatar :nombre="$nombre" :src="$catalogo->avatar($registro)" class="size-11 text-sm" />
                                    <span class="min-w-0">
                                        <a href="{{ route($clave.'.show', $registro->getKey()) }}" class="block font-semibold text-tinta hover:underline">{{ $nombre }}</a>
                                        <span class="codigo mt-1">{{ $registro->codigo }}</span>
                                    </span>
                                </span>
                            </td>
                            <td data-rotulo="Contacto" class="px-4 py-3">
                                <span class="block">
                                    <span class="flex items-center gap-1.5"><x-heroicon-o-envelope class="size-4 shrink-0 text-bosque-500" aria-hidden="true" /><span class="break-all">{{ $registro->correo ?: 'Sin correo' }}</span></span>
                                    <span class="mt-1 flex items-center gap-1.5 text-stone-600"><x-heroicon-o-phone class="size-4 shrink-0 text-bosque-500" aria-hidden="true" />{{ $registro->telefono ?: 'Sin teléfono' }}</span>
                                </span>
                            </td>
                            @if ($clave === 'clientes')
                                <td data-rotulo="Pedidos" class="px-4 py-3 font-semibold tabular-nums">{{ $registro->ordenes_count }}</td>
                                <td data-rotulo="Digitales" class="px-4 py-3 font-semibold tabular-nums">{{ $registro->licencias_count }}</td>
                                <td data-rotulo="Último pedido" class="whitespace-nowrap px-4 py-3 tabular-nums">{{ $fecha($registro->ultimoPedido) }}</td>
                            @else
                                <td data-rotulo="RTN" class="px-4 py-3"><span class="codigo">{{ $registro->rtn ?: '—' }}</span></td>
                                <td data-rotulo="Entradas" class="px-4 py-3 font-semibold tabular-nums">{{ $registro->reposiciones_count }}</td>
                                <td data-rotulo="Última entrada" class="whitespace-nowrap px-4 py-3 tabular-nums">{{ $fecha($registro->ultimaEntrada) }}</td>
                            @endif
                            <td data-rotulo="Estado" class="px-4 py-3"><span class="pildora pildora-{{ $registro->estado->nombre === 'Activo' ? 'ok' : 'neutro' }}">{{ $registro->estado->nombre }}</span></td>
                        @endif
                        <td data-rotulo="" class="w-px whitespace-nowrap px-4 py-2 text-right">
                            @include('catalogos._acciones')
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<x-resultados :paginador="$registros" singular="registro" plural="registros" />
