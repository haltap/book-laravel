{{-- Libro digital de la biblioteca ($licencia): de pie en la repisa, con un separador que marca el avance. --}}
@php $avance = (float) $licencia->porcentajeAvance; @endphp
<li class="group tarjeta ficha-lectura">
    <div class="ficha-lectura-atril">
        <a href="{{ route('estanteria.titulo', $licencia->licenciaLecturaId) }}" tabindex="-1" aria-hidden="true" class="ficha-lectura-portada"><x-portada :libro="$licencia->libro" /></a>
        <span @class(['separador', 'es-terminado' => $avance >= 100, 'es-nuevo' => $avance <= 0])>{{ $avance >= 100 ? 'Terminado' : ($avance > 0 ? round($avance).' %' : 'Nuevo') }}</span>
        @if ($licencia->libro->trashed())<span class="insignia absolute left-2 top-2 bg-stone-800 text-white">Histórico</span>@endif
    </div>
    <div class="flex grow flex-col p-3">
        <h2 class="ficha-lectura-titulo"><a href="{{ route('estanteria.titulo', $licencia->licenciaLecturaId) }}" class="hover:underline">{{ $licencia->libro->titulo }}</a></h2>
        <p class="text-sm italic text-stone-600">{{ $licencia->libro->autores->pluck('nombreCompleto')->join(', ') }}</p>
        @if ($licencia->libro->saga)<p class="text-xs text-tierra-oscura">{{ $licencia->libro->saga }} · tomo {{ $licencia->libro->numeroTomo }}</p>@endif
        <div class="mt-auto pt-3">
            <x-avance-lectura :porcentaje="$licencia->porcentajeAvance" />
            <a href="{{ route('estanteria.leer', $licencia->licenciaLecturaId) }}" class="boton-primario mt-2 w-full">
                <x-heroicon-o-book-open class="size-4" aria-hidden="true" />{{ $avance >= 100 ? 'Releer' : ($avance > 0 ? 'Continuar' : 'Leer ahora') }}<span class="sr-only"> {{ $licencia->libro->titulo }}</span>
            </a>
        </div>
    </div>
</li>
