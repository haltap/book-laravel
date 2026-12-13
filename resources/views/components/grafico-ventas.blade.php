{{-- Barras apiladas por mes (físico + digital). Accesible: resumen en texto, etiquetas de valor
     visibles y la misma información en una tabla; el color no es la única pista. --}}
@props(['meses'])
@php
    $maximo = max(1, $meses->max(fn ($m) => $m['fisico'] + $m['digital']));
    $paso = 10 ** max(0, strlen((string) (int) $maximo) - 1);
    $tope = (int) (ceil($maximo / $paso) * $paso);
    [$ancho, $alto, $izq, $abajo, $arriba] = [520, 240, 52, 30, 14];
    $area = $alto - $abajo - $arriba;
    $columna = ($ancho - $izq - 8) / max(1, $meses->count());
    $barra = min(46, $columna * .6);
    $total = $meses->sum(fn ($m) => $m['fisico'] + $m['digital']);
    $mejor = $meses->sortByDesc(fn ($m) => $m['fisico'] + $m['digital'])->first();
@endphp
<figure class="m-0">
    <figcaption id="graf-ventas-t" class="text-sm text-stone-700">
        Ventas pagadas sin ISV de los últimos {{ $meses->count() }} meses: <strong>L {{ number_format($total, 2) }}</strong>.
        @if ($total > 0)Mejor mes: {{ $mejor['etiqueta'] }} (L {{ number_format($mejor['fisico'] + $mejor['digital'], 2) }}).@endif
    </figcaption>
    <svg viewBox="0 0 {{ $ancho }} {{ $alto }}" class="mt-2 w-full" role="img" aria-labelledby="graf-ventas-t">
        @foreach ([0, .25, .5, .75, 1] as $f)
            @php $y = $arriba + $area - $area * $f; @endphp
            <line x1="{{ $izq }}" x2="{{ $ancho - 4 }}" y1="{{ $y }}" y2="{{ $y }}" class="stroke-stone-300" stroke-width="1" stroke-dasharray="{{ $f > 0 ? '3 3' : '0' }}"/>
            <text x="{{ $izq - 6 }}" y="{{ $y + 4 }}" text-anchor="end" font-size="11" class="fill-stone-600">{{ number_format($tope * $f) }}</text>
        @endforeach
        @foreach ($meses as $i => $mes)
            @php
                $x = $izq + $columna * $i + ($columna - $barra) / 2;
                $hF = $area * $mes['fisico'] / $tope;
                $hD = $area * $mes['digital'] / $tope;
                $base = $arriba + $area;
                $suma = $mes['fisico'] + $mes['digital'];
            @endphp
            @if ($hF > 0)<rect x="{{ $x }}" y="{{ $base - $hF }}" width="{{ $barra }}" height="{{ $hF }}" fill="#B08968" rx="2"/>@endif
            @if ($hD > 0)<rect x="{{ $x }}" y="{{ $base - $hF - $hD }}" width="{{ $barra }}" height="{{ $hD }}" fill="#386641" class="barra-digital" rx="2"/>@endif
            @if ($suma > 0)<text x="{{ $x + $barra / 2 }}" y="{{ $base - $hF - $hD - 4 }}" text-anchor="middle" font-size="10" font-weight="600" class="fill-tinta">{{ number_format($suma) }}</text>@endif
            <text x="{{ $x + $barra / 2 }}" y="{{ $alto - 10 }}" text-anchor="middle" font-size="11" class="fill-stone-700">{{ $mes['etiqueta'] }}</text>
        @endforeach
    </svg>
    <div class="mt-1 flex flex-wrap gap-4 text-xs text-stone-700" aria-hidden="true">
        <span class="inline-flex items-center gap-1.5"><span class="size-3 rounded-sm" style="background:#B08968"></span>Físico</span>
        <span class="inline-flex items-center gap-1.5"><span class="barra-digital-leyenda size-3 rounded-sm" style="background:#386641"></span>Digital</span>
        <span>Valores en lempiras</span>
    </div>
    <details class="mt-2 text-sm">
        <summary class="cursor-pointer font-medium text-bosque-800">Ver los datos en una tabla</summary>
        <table class="mt-2 w-full text-left tabular-nums">
            <caption class="sr-only">Ventas por mes</caption>
            <thead class="text-xs uppercase text-stone-600"><tr><th scope="col" class="py-1">Mes</th><th scope="col">Físico</th><th scope="col">Digital</th><th scope="col">Total</th></tr></thead>
            <tbody>
                @foreach ($meses as $mes)
                    <tr class="border-t border-stone-100"><th scope="row" class="py-1 font-normal">{{ $mes['etiqueta'] }}</th><td>L {{ number_format($mes['fisico'], 2) }}</td><td>L {{ number_format($mes['digital'], 2) }}</td><td>L {{ number_format($mes['fisico'] + $mes['digital'], 2) }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </details>
</figure>
