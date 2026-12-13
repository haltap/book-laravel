{{-- Acciones de un registro en el listado. Las etiquetas se pueden retirar desde aquí. --}}
<span class="inline-flex items-center gap-1">
    <a href="{{ route($catalogo->clave().'.show', $registro->getKey()) }}" class="accion" title="Ver"><x-heroicon-o-eye class="size-4" aria-hidden="true" /><span class="sr-only">Ver {{ $catalogo->nombre($registro) }}</span></a>
    <a href="{{ route($catalogo->clave().'.edit', $registro->getKey()) }}" class="accion" title="Editar"><x-heroicon-o-pencil-square class="size-4" aria-hidden="true" /><span class="sr-only">Editar {{ $catalogo->nombre($registro) }}</span></a>
    @if ($registro instanceof \App\Models\Etiqueta)
        <form method="POST" action="{{ route('etiquetas.destroy', $registro->getKey()) }}" data-confirmar="¿Retirar «{{ $registro->nombre }}»? {{ $catalogo->avisoRetiro() }}" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="accion accion-peligro" title="Eliminar"><x-heroicon-o-trash class="size-4" aria-hidden="true" /><span class="sr-only">Eliminar {{ $registro->nombre }}</span></button>
        </form>
    @endif
</span>
