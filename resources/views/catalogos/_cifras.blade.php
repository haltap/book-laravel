{{-- Fichas de cifras. $cifras: [rótulo, valor, icono, contexto (opcional)]. --}}
@if ($cifras)
    <ul class="grid grid-cols-2 gap-3 {{ count($cifras) === 3 ? 'lg:grid-cols-3' : (count($cifras) > 1 ? 'lg:grid-cols-4' : '') }}">
        @foreach ($cifras as $cifra)
            <li class="tarjeta kpi flex items-start gap-3 p-3 sm:p-4">
                <span class="hidden size-10 shrink-0 place-items-center sm:grid rounded-xl bg-bosque-100 text-bosque-700"><x-dynamic-component :component="'heroicon-o-'.$cifra[2]" class="size-5" aria-hidden="true" /></span>
                <span class="min-w-0">
                    <span class="block text-xs font-medium uppercase tracking-wide text-stone-600">{{ $cifra[0] }}</span>
                    <span class="block text-xl font-bold leading-tight tabular-nums sm:text-2xl">{{ $cifra[1] }}</span>
                    @isset($cifra[3])<span class="mt-0.5 block text-xs text-tierra-oscura">{{ $cifra[3] }}</span>@endisset
                </span>
            </li>
        @endforeach
    </ul>
@endif
