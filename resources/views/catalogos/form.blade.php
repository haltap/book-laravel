@extends('layouts.app')

@php
    $titulo = ($registro ? 'Editar ' : 'Agregar ').$catalogo->singular();
    $volver = $registro ? route($catalogo->clave().'.show', $registro->getKey()) : \App\Support\Listado::url($catalogo->clave());
    $rotulos = ['fisico' => ['Edición impresa', 'book-open'], 'digital' => ['Libro digital', 'device-tablet']];
@endphp

@section('title', $titulo)

@section('content')
    <div class="mx-auto max-w-6xl">
    <header class="text-center">
        <nav aria-label="Ruta" class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url($catalogo->clave()) }}" class="hover:underline">{{ $catalogo->titulo() }}</a> /</nav>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight">{{ $titulo }}</h1>
        <p class="mt-1 text-sm text-stone-600">Los campos con <span class="text-red-700" aria-hidden="true">*</span><span class="sr-only">asterisco</span> son obligatorios.</p>
    </header>

    @if ($errors->any())
        <x-aviso tipo="error" class="mt-4">
            <p class="font-semibold">Revise {{ $errors->count() === 1 ? 'este dato' : 'estos '.$errors->count().' datos' }} antes de guardar:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $mensaje)<li>{{ $mensaje }}</li>@endforeach
            </ul>
        </x-aviso>
    @endif

    <div class="mt-4 grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_18rem]">
    <form method="POST" enctype="multipart/form-data" novalidate data-una-vez class="tarjeta grid content-start gap-x-5 gap-y-5 p-5 sm:grid-cols-2 sm:p-8"
          action="{{ $registro ? route($catalogo->clave().'.update', $registro->getKey()) : route($catalogo->clave().'.store') }}">
        @csrf
        @if ($registro) @method('PUT') @endif

        @foreach ($catalogo->campos($registro) as $campo)
            @php
                $nombre = $campo['nombre'];
                $tipo = $campo['tipo'];
                $valor = old($nombre, $registro && $tipo !== 'file' ? $catalogo->valor($registro, $nombre) : ($campo['porDefecto'] ?? null));
                $solo = $campo['solo'] ?? null;
                $error = $errors->first($nombre) ?: $errors->first($nombre.'.*');
            @endphp
            <div @class([
                    'sm:col-span-2' => in_array($tipo, ['textarea', 'multiple', 'chips'], true) || ($campo['ancho'] ?? false) || $tipo === 'file',
                    'rounded-lg bg-bosque-50 p-3 ring-1 ring-bosque-200' => $solo,
                ])
                 @if ($solo) data-solo="{{ $solo }}" @endif @isset($campo['dependeDe']) data-depende-de="{{ implode(',', $campo['dependeDe']) }}" @endisset>
                @if ($tipo === 'checkbox')
                    <input type="hidden" name="{{ $nombre }}" value="0">
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input id="{{ $nombre }}" type="checkbox" name="{{ $nombre }}" value="1" @checked((bool) $valor) class="size-5 rounded border-stone-400 text-bosque-700">
                        {{ $campo['etiqueta'] }}
                    </label>
                @else
                    <label for="{{ $nombre }}" id="etiqueta-{{ $nombre }}" class="etiqueta flex flex-wrap items-center gap-2">
                        <span>{{ $campo['etiqueta'] }}@if ($campo['requerido'] ?? false) <span class="text-red-700" aria-hidden="true">*</span><span class="sr-only">(obligatorio)</span>@elseif (isset($campo['nota']))<span class="ml-1 font-normal text-stone-600">({{ $campo['nota'] }})</span>@elseif ($tipo !== 'file' && $tipo !== 'checkbox')<span class="ml-1 font-normal text-stone-600">(opcional)</span>@endif</span>
                        @if ($solo)<span class="insignia border border-bosque-300 bg-bosque-100 text-bosque-800"><x-dynamic-component :component="'heroicon-o-'.$rotulos[$solo][1]" class="size-3" aria-hidden="true" />{{ $rotulos[$solo][0] }}</span>@endif
                    </label>
                @endif

                @if ($tipo === 'select')
                    <select id="{{ $nombre }}" name="{{ $nombre }}" class="campo" @if (count($campo['opciones']) > 8 || ($campo['buscable'] ?? false)) data-buscable="Buscar {{ mb_strtolower($campo['etiqueta']) }}…" @endif @isset($campo['formatos']) data-formatos='@json($campo['formatos'])' @endisset @isset($campo['vinculo']) data-vinculo="formatoLibroId" @endisset
                            @if ($error) aria-invalid="true" aria-describedby="error-{{ $nombre }}" @endif>
                        <option value="">{{ $campo['vacio'] ?? 'Seleccione…' }}</option>
                        @foreach ($campo['opciones'] as $id => $texto)
                            <option value="{{ $id }}" @selected((string) $valor === (string) $id) @isset($campo['vinculo'][$id]) data-edicion="{{ $campo['vinculo'][$id] }}" @endisset>{{ $texto }}</option>
                        @endforeach
                    </select>
                @elseif ($tipo === 'multiple')
                    <select id="{{ $nombre }}" name="{{ $nombre }}[]" class="campo" multiple size="7" @if (count($campo['opciones']) > 8) data-buscable="Buscar {{ mb_strtolower($campo['etiqueta']) }}…" @endif @if ($error) aria-invalid="true" aria-describedby="error-{{ $nombre }}" @endif>
                        @foreach ($campo['opciones'] as $id => $texto)
                            <option value="{{ $id }}" @selected(in_array($id, array_map('intval', (array) $valor), true))>{{ $texto }}</option>
                        @endforeach
                    </select>
                @elseif ($tipo === 'chips')
                    <div role="group" aria-labelledby="etiqueta-{{ $nombre }}" @class(['mt-1 flex flex-wrap gap-2', 'max-h-56 overflow-y-auto rounded-xl border border-bosque-200 bg-bosque-50/60 p-3' => $campo['caja'] ?? false]) @if (count($campo['opciones']) > 10) data-buscable-pastillas="Buscar {{ mb_strtolower($campo['etiqueta']) }}…" @endif>
                        <input type="hidden" name="{{ $nombre }}[]" value="">
                        @forelse ($campo['opciones'] as $id => $texto)
                            <label class="chip-opcion">
                                <input @if ($loop->first) id="{{ $nombre }}" @endif type="checkbox" name="{{ $nombre }}[]" value="{{ $id }}" @checked(in_array($id, array_map('intval', array_filter((array) $valor, 'is_numeric')), true)) class="peer sr-only">
                                <span>{{ $texto }}</span>
                            </label>
                        @empty
                            <p class="text-sm text-stone-600">Aún no hay etiquetas: escriba las nuevas abajo o créelas en Etiquetas.</p>
                        @endforelse
                    </div>
                @elseif ($tipo === 'textarea')
                    <textarea id="{{ $nombre }}" name="{{ $nombre }}" rows="{{ $campo['filas'] ?? 3 }}" class="campo" @isset($campo['max']) maxlength="{{ $campo['max'] }}" @endisset
                              @if ($error) aria-invalid="true" aria-describedby="error-{{ $nombre }}" @endif>{{ $valor }}</textarea>
                @elseif ($tipo === 'file' && ($campo['vista'] ?? false))
                    {{-- Selector de imagen con vista previa inmediata, validación en el navegador y opción de quitar. --}}
                    @php
                        $pendiente = \App\Support\ArchivosPendientes::de($nombre);
                        $actual = $pendiente ? \App\Support\ArchivosPendientes::vistaPrevia($pendiente)
                            : ($registro && ! old($campo['quitar']) ? $catalogo->imagen($registro) : null);
                    @endphp
                    <div data-vista class="mt-1 flex flex-wrap items-start gap-4">
                        <div class="relative grid aspect-[2/3] w-28 shrink-0 place-items-center overflow-hidden rounded-lg border border-dashed border-bosque-300 bg-bosque-100 text-center text-xs text-bosque-800">
                            <img data-vista-img alt="Vista previa de la imagen elegida" @if ($actual) src="{{ $actual }}" data-actual="1" @else hidden @endif class="size-full object-cover">
                            <span data-vista-vacio @if ($actual) hidden @endif class="grid justify-items-center gap-1 px-2"><x-heroicon-o-photo class="size-7" aria-hidden="true" />Sin imagen. Se mostrará una ilustrada.</span>
                        </div>
                        <div class="grid min-w-52 flex-1 gap-2">
                            <input id="{{ $nombre }}" name="{{ $nombre }}" type="file" accept="{{ $campo['acepta'] }}" class="campo" @if ($error) aria-invalid="true" aria-describedby="error-{{ $nombre }}" @endif>
                            <input type="hidden" name="{{ $campo['quitar'] }}" value="0" data-vista-quitar-valor>
                            @if ($pendiente)
                                <input type="hidden" name="{{ $nombre }}Pendiente" value="{{ $pendiente['clave'] }}">
                                <p class="text-xs font-medium text-bosque-800">Se conservó «{{ $pendiente['nombre'] }}»: no necesita elegirla otra vez.</p>
                            @endif
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" data-vista-quitar class="boton-secundario" @if (! $actual) hidden @endif><x-heroicon-o-trash class="size-4" aria-hidden="true" />Quitar imagen</button>
                            </div>
                            <p data-vista-aviso role="alert" class="min-h-4 text-xs text-red-700"></p>
                        </div>
                    </div>
                @elseif ($tipo === 'file')
                    @if ($pendiente = \App\Support\ArchivosPendientes::de($nombre))
                        <input type="hidden" name="{{ $nombre }}Pendiente" value="{{ $pendiente['clave'] }}">
                        <p class="mb-1 text-sm font-medium text-bosque-800">Se conservó «{{ $pendiente['nombre'] }}»: no necesita elegirlo otra vez.</p>
                    @endif
                    <input id="{{ $nombre }}" name="{{ $nombre }}" type="file" accept="{{ $campo['acepta'] ?? 'application/pdf' }}" class="campo" @if ($error) aria-invalid="true" aria-describedby="error-{{ $nombre }}" @endif>
                @elseif ($tipo !== 'checkbox')
                    @isset($campo['generar'])
                        <div class="flex gap-2">
                    @endisset
                    <input id="{{ $nombre }}" name="{{ $nombre }}" type="{{ $tipo }}" value="{{ ($campo['bloqueado'] ?? false) ? $catalogo->valor($registro, $nombre) : $valor }}" @class(['campo', 'cursor-not-allowed bg-stone-100 text-stone-600' => $campo['bloqueado'] ?? false]) @if ($campo['bloqueado'] ?? false) readonly aria-readonly="true" @endif @isset($campo['max']) maxlength="{{ $campo['max'] }}" @endisset
                           @if ($tipo === 'number') min="{{ $campo['min'] ?? 0 }}" step="{{ $campo['paso'] ?? '1' }}" @endif
                           @if ($tipo === 'date') min="{{ $campo['desde'] ?? '' }}" max="{{ $campo['hasta'] ?? '' }}" @endif
                           @if ($error) aria-invalid="true" aria-describedby="error-{{ $nombre }}" @endif>
                    @isset($campo['generar'])
                            <button type="button" class="boton-secundario shrink-0" data-generar="{{ $campo['generar'] }}" data-generar-destino="{{ $nombre }}" @isset($campo['generarCon']) data-generar-con="{{ $campo['generarCon'] }}" @endisset><x-heroicon-o-sparkles class="size-4" aria-hidden="true" />Generar</button>
                        </div>
                    @endisset
                @endif
                @isset($campo['ayuda'])<p class="mt-1 text-xs text-stone-600">{{ $campo['ayuda'] }}</p>@endisset
                @if ($error)<p id="error-{{ $nombre }}" class="mt-1 text-sm text-red-700">{{ $error }}</p>@endif
            </div>
        @endforeach

        <div class="flex flex-col-reverse items-stretch gap-2 border-t border-stone-200 pt-5 sm:col-span-2 sm:flex-row sm:justify-center">
            <a href="{{ $volver }}" class="boton-secundario justify-center sm:min-w-32">Cancelar</a>
            <button type="submit" class="boton-primario justify-center sm:min-w-40" data-una-vez-texto="Guardando…"><x-heroicon-o-check class="size-4" aria-hidden="true" />Guardar</button>
        </div>
    </form>
    @php $iconos = ['libros' => 'book-open', 'categorias' => 'folder', 'etiquetas' => 'tag', 'autores' => 'pencil-square', 'clientes' => 'users', 'proveedores' => 'building-storefront']; @endphp
    <x-separador titulo="Antes de guardar" id="titulo-ayuda" :icono="$iconos[$catalogo->clave()] ?? 'squares-2x2'" :consejos="$catalogo->consejos()" />
    </div>
    </div>
@endsection
