{{--
    Campo de la barra de filtros: etiqueta + control.
    tipo: select (opciones valor => texto), date o number.
--}}
@props(['name', 'label', 'tipo' => 'select', 'opciones' => [], 'valor' => null, 'span' => 2, 'vacio' => 'Todos', 'id' => null])
@php
    $id = $id ?? $name;
    $iconos = ['categoria' => 'folder', 'formato' => 'book-open', 'anio' => 'calendar-days', 'disponibilidad' => 'cube', 'estado' => 'check-circle',
        'activo' => 'check-circle', 'orden' => 'arrows-up-down', 'per_page' => 'list-bullet', 'nacionalidad' => 'globe-americas'];
    $icono = $iconos[$name] ?? ($tipo === 'date' ? 'calendar-days' : 'funnel');
@endphp
<div class="w-[calc(50%-.375rem)] min-w-0 sm:w-40">
    <label for="{{ $id }}" class="etiqueta filtro-rotulo"><x-dynamic-component :component="'heroicon-o-'.$icono" class="size-3.5" aria-hidden="true" />{{ $label }}</label>
    @if ($tipo === 'select')
        <select id="{{ $id }}" name="{{ $name }}" {{ $attributes->class(['campo']) }}>
            @if ($vacio !== false && $vacio !== null)<option value="">{{ $vacio }}</option>@endif
            @foreach ($opciones as $v => $texto)
                <option value="{{ $v }}" @selected((string) $valor === (string) $v)>{{ $texto }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $id }}" type="{{ $tipo }}" name="{{ $name }}" value="{{ $valor }}" {{ $attributes->class(['campo']) }}>
    @endif
</div>
