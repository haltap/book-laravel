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
    @endphp
    <div class="registro overflow-x-auto">
        <table class="registro-tabla registro-catalogo">
            <caption class="sr-only">{{ $catalogo->titulo() }}</caption>
            <thead>
                <tr>
                    @foreach ($encabezados as $encabezado)
                        <th scope="col">{{ $encabezado }}</th>
                    @endforeach
                    <th scope="col" class="w-px"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($registros as $registro)
                    @php
                        $lomo = match (true) {
                            $clave !== 'libros' => $registro->estado->nombre === 'Activo' ? 'es-verde' : '',
                            ! $registro->formato->permiteFisico => 'es-violeta',
                            $registro->existenciasFisicas === 0 => 'es-rojo',
                            $registro->existenciasFisicas <= \App\Models\Libro::POCAS_UNIDADES => 'es-ambar',
                            default => 'es-verde',
                        };
                    @endphp
                    <tr class="{{ $lomo }}">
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
                            <td data-rotulo="Libro">
                                <span class="flex items-center gap-3">
                                    <x-portada :libro="$registro" mini class="w-12 shrink-0" />
                                    <span class="min-w-0">
                                        <a href="{{ route('libros.show', $registro->libroId) }}" class="obra-titulo block text-tinta hover:underline">{{ $registro->titulo }}</a>
                                        <span class="block text-xs text-stone-600">{{ $registro->autores->pluck('nombreCompleto')->join(', ') ?: 'Sin autor' }}</span>
                                        <span class="folio mt-1">{{ $registro->isbn }}</span>
                                    </span>
                                </span>
                            </td>
                            <td data-rotulo="Categoría">{{ $registro->categoria->nombre }}</td>
                            <td data-rotulo="Formato" class="whitespace-nowrap">
                                <span @class(['insignia', 'bg-bosque-700 text-white' => $formato === 'Físico', 'bg-tierra-oscura text-white' => $formato === 'Digital', 'border border-bosque-300 bg-bosque-100 text-bosque-800' => $formato === 'Híbrido'])>{{ $formato }}</span>
                            </td>
                            <td data-rotulo="Precio" class="whitespace-nowrap"><span class="importe">L {{ number_format((float) $registro->precioVenta, 2) }}</span></td>
                            <td data-rotulo="Existencias" class="whitespace-nowrap"><span class="pildora pildora-{{ $tono }} tabular-nums">{{ $texto }}</span></td>
                        @else
                            @php $nombre = $catalogo->nombre($registro); @endphp
                            <td data-rotulo="{{ $encabezados[0] }}">
                                <span class="flex items-center gap-3">
                                    <x-avatar :nombre="$nombre" :src="$catalogo->avatar($registro)" class="size-11 text-sm" />
                                    <span class="min-w-0">
                                        <a href="{{ route($clave.'.show', $registro->getKey()) }}" class="obra-titulo block text-tinta hover:underline">{{ $nombre }}</a>
                                        <span class="folio mt-1">{{ $registro->codigo }}</span>
                                    </span>
                                </span>
                            </td>
                            <td data-rotulo="Contacto">
                                <span class="block">
                                    <span class="flex items-center gap-1.5"><x-heroicon-o-envelope class="size-4 shrink-0 text-bosque-500" aria-hidden="true" /><span class="break-all">{{ $registro->correo ?: 'Sin correo' }}</span></span>
                                    <span class="mt-1 flex items-center gap-1.5 text-stone-600"><x-heroicon-o-phone class="size-4 shrink-0 text-bosque-500" aria-hidden="true" />{{ $registro->telefono ?: 'Sin teléfono' }}</span>
                                </span>
                            </td>
                            @if ($clave === 'clientes')
                                <td data-rotulo="Pedidos" ><span class="conteo"><x-heroicon-o-shopping-bag class="size-4" aria-hidden="true" />{{ $registro->ordenes_count }}</span></td>
                                <td data-rotulo="Digitales" ><span class="conteo"><x-heroicon-o-device-tablet class="size-4" aria-hidden="true" />{{ $registro->licencias_count }}</span></td>
                                <td data-rotulo="Último pedido" class="whitespace-nowrap">@if ($registro->ultimoPedido)<x-fecha-ficha :fecha="\Illuminate\Support\Carbon::parse($registro->ultimoPedido)" />@else — @endif</td>
                            @else
                                <td data-rotulo="RTN"><span class="folio">{{ $registro->rtn ?: '—' }}</span></td>
                                <td data-rotulo="Entradas" ><span class="conteo"><x-heroicon-o-truck class="size-4" aria-hidden="true" />{{ $registro->reposiciones_count }}</span></td>
                                <td data-rotulo="Última entrada" class="whitespace-nowrap">@if ($registro->ultimaEntrada)<x-fecha-ficha :fecha="\Illuminate\Support\Carbon::parse($registro->ultimaEntrada)" />@else — @endif</td>
                            @endif
                            <td data-rotulo="Estado"><span class="pildora pildora-{{ $registro->estado->nombre === 'Activo' ? 'ok' : 'neutro' }}">{{ $registro->estado->nombre }}</span></td>
                        @endif
                        <td data-rotulo="" class="w-px whitespace-nowrap text-right">
                            @include('catalogos._acciones')
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<x-resultados :paginador="$registros" singular="registro" plural="registros" />
