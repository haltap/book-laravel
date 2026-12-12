{{--
    Campo de la barra de filtros: etiqueta + control alineados en la cuadrícula de 12 columnas.
    tipo: select (opciones valor => texto), date o number. «span» = columnas que ocupa en pantallas grandes.
--}}
@props(['name', 'label', 'tipo' => 'select', 'opciones' => [], 'valor' => null, 'span' => 2, 'vacio' => 'Todos', 'id' => null])
@php
    $anchos = [2 => 'lg:col-span-2', 3 => 'lg:col-span-3', 4 => 'lg:col-span-4', 6 => 'lg:col-span-6'];
    $id = $id ?? $name;
@endphp
<div class="min-w-0 {{ $anchos[$span] ?? 'lg:col-span-2' }}">
    <label for="{{ $id }}" class="etiqueta">{{ $label }}</label>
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
