{{-- Barras apiladas por mes (físico + digital). Accesible: resumen en texto, total sobre cada barra,
     detalle al pasar el cursor y la misma información en una tabla; el color no es la única pista. --}}
@props(['meses'])
@php
    $maximo = max(1, $meses->max(fn ($m) => $m['fisico'] + $m['digital']));
    $paso = 10 ** max(0, strlen((string) (int) $maximo) - 1);
    $tope = (int) (ceil($maximo / $paso) * $paso);
    [$ancho, $alto, $izq, $abajo, $arriba] = [520, 240, 46, 28, 18];
    $area = $alto - $abajo - $arriba;
    $columna = ($ancho - $izq - 8) / max(1, $meses->count());
    $barra = min(30, $columna * .5);
    $total = $meses->sum(fn ($m) => $m['fisico'] + $m['digital']);
    $mejor = $meses->sortByDesc(fn ($m) => $m['fisico'] + $m['digital'])->first();
    // Extremo superior redondeado (4 px) y base recta.
    $tramo = function (float $x, float $y, float $w, float $h, bool $punta) {
        $r = $punta ? min(4, $h) : 0;

        return "M{$x},".($y + $h).'V'.($y + $r)."q0,-{$r} {$r},-{$r}h".($w - 2 * $r)."q{$r},0 {$r},{$r}V".($y + $h).'Z';
    };
@endphp
<figure class="m-0">
    <figcaption id="graf-ventas-t" class="text-sm text-stone-700">
        Ventas pagadas sin ISV de los últimos {{ $meses->count() }} meses: <strong class="tabular-nums">L {{ number_format($total, 2) }}</strong>.
        @if ($total > 0)Mejor mes: {{ $mejor['etiqueta'] }} (L {{ number_format($mejor['fisico'] + $mejor['digital'], 2) }}).@endif
    </figcaption>
    <p class="leyenda mt-2" aria-hidden="true"><span><i class="serie-fisico"></i>Físico</span><span><i class="serie-digital"></i>Digital</span><span class="ml-auto">Lempiras</span></p>
    <svg viewBox="0 0 {{ $ancho }} {{ $alto }}" class="mt-1 w-full" role="img" aria-labelledby="graf-ventas-t">
        @foreach ([0, .5, 1] as $f)
            @php $y = $arriba + $area - $area * $f; @endphp
            <line x1="{{ $izq }}" x2="{{ $ancho - 4 }}" y1="{{ $y }}" y2="{{ $y }}" class="stroke-stone-200 dark:stroke-white/10" stroke-width="1"/>
            <text x="{{ $izq - 8 }}" y="{{ $y + 4 }}" text-anchor="end" font-size="11" class="fill-stone-600">{{ number_format($tope * $f) }}</text>
        @endforeach
        @foreach ($meses as $i => $mes)
            @php
                $x = $izq + $columna * $i + ($columna - $barra) / 2;
                $hF = $area * $mes['fisico'] / $tope;
                $hD = $area * $mes['digital'] / $tope;
                $base = $arriba + $area;
                $suma = $mes['fisico'] + $mes['digital'];
                $hueco = $hF > 0 && $hD > 2 ? 2 : 0;
            @endphp
            <g class="mes">
                <title>{{ $mes['etiqueta'] }}: físico L {{ number_format($mes['fisico'], 2) }}, digital L {{ number_format($mes['digital'], 2) }}</title>
                <rect x="{{ $izq + $columna * $i }}" y="{{ $arriba }}" width="{{ $columna }}" height="{{ $area }}" class="mes-fondo" rx="6"/>
                @if ($hF > 0)<path d="{{ $tramo($x, $base - $hF, $barra, $hF, $hD <= 0) }}" class="relleno-fisico"/>@endif
                @if ($hD > 0)<path d="{{ $tramo($x, $base - $hF - $hD, $barra, $hD - $hueco, true) }}" class="relleno-digital"/>@endif
                @if ($suma > 0)<text x="{{ $x + $barra / 2 }}" y="{{ $base - $hF - $hD - 6 }}" text-anchor="middle" font-size="11" font-weight="600" class="fill-tinta">{{ number_format($suma) }}</text>@endif
                <text x="{{ $x + $barra / 2 }}" y="{{ $alto - 8 }}" text-anchor="middle" font-size="11" class="fill-stone-600">{{ $mes['etiqueta'] }}</text>
            </g>
        @endforeach
    </svg>
    <details class="mt-2 text-sm">
        <summary class="cursor-pointer font-medium text-bosque-800">Ver los datos en una tabla</summary>
        <div class="overflow-x-auto">
            <table class="mt-2 w-full text-left tabular-nums">
                <caption class="sr-only">Ventas por mes</caption>
                <thead class="text-xs uppercase text-stone-600"><tr><th scope="col" class="py-1">Mes</th><th scope="col">Físico</th><th scope="col">Digital</th><th scope="col">Total</th></tr></thead>
                <tbody>
                    @foreach ($meses as $mes)
                        <tr class="border-t border-stone-100"><th scope="row" class="py-1 font-normal">{{ $mes['etiqueta'] }}</th><td>L {{ number_format($mes['fisico'], 2) }}</td><td>L {{ number_format($mes['digital'], 2) }}</td><td>L {{ number_format($mes['fisico'] + $mes['digital'], 2) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </details>
</figure>
