{{-- Tarjeta de un libro digital de la biblioteca ($licencia). --}}
@php $avance = (float) $licencia->porcentajeAvance; @endphp
<li class="group tarjeta flex flex-col p-3 transition duration-200 hover:-translate-y-1 hover:border-bosque-300 hover:shadow-lg">
    <div class="relative">
        <a href="{{ route('estanteria.titulo', $licencia->licenciaLecturaId) }}" tabindex="-1" aria-hidden="true"><x-portada :libro="$licencia->libro" /></a>
        @if ($licencia->libro->trashed())<span class="insignia absolute right-1 top-1 bg-stone-800 text-white">Histórico</span>@endif
        @if ($avance >= 100)<span class="insignia absolute left-1 top-1 bg-bosque-700 text-white">Terminado</span>@endif
    </div>
    <h2 class="mt-3 text-base font-semibold leading-snug"><a href="{{ route('estanteria.titulo', $licencia->licenciaLecturaId) }}" class="hover:underline">{{ $licencia->libro->titulo }}</a></h2>
    <p class="text-sm text-stone-600">{{ $licencia->libro->autores->pluck('nombreCompleto')->join(', ') }}</p>
    @if ($licencia->libro->saga)<p class="text-xs text-tierra-oscura">{{ $licencia->libro->saga }} · tomo {{ $licencia->libro->numeroTomo }}</p>@endif
    <div class="mt-auto pt-3">
        <x-avance-lectura :porcentaje="$licencia->porcentajeAvance" />
        <a href="{{ route('estanteria.leer', $licencia->licenciaLecturaId) }}" class="boton-primario mt-2 w-full">
            <x-heroicon-o-book-open class="size-4" aria-hidden="true" />{{ $avance >= 100 ? 'Releer' : ($avance > 0 ? 'Continuar' : 'Leer ahora') }}<span class="sr-only"> {{ $licencia->libro->titulo }}</span>
        </a>
    </div>
</li>
