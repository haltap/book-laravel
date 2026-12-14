@props(['ruta', 'numero', 'pregunta', 'consecuencia', 'compacto' => false])

<form method="POST" action="{{ $ruta }}" class="inline" data-confirmar="¿{{ $pregunta }} {{ $numero }}? {{ $consecuencia }}" data-confirmar-boton="Eliminar" data-confirmar-tono="peligro">
    @csrf
    @method('DELETE')
    @if ($compacto)
        <button type="submit" class="eliminar-fila" title="Eliminar {{ $numero }}">
            <x-heroicon-o-trash class="size-4" aria-hidden="true" /><span class="sr-only">Eliminar {{ $numero }}</span>
        </button>
    @else
        <button type="submit" class="boton-peligro">Eliminar</button>
    @endif
</form>
