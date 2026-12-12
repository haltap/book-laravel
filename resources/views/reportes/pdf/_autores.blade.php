@php $l = $datos['lectura']; @endphp
<h2>Autores más vendidos</h2>
@if ($datos['autoresVendidos']->isEmpty())
    <p class="vacio">Sin ventas en el período.</p>
@else
    <table class="datos">
        <tr><th class="centro" style="width:5%">#</th><th>Autor</th><th class="der">Unidades</th><th class="der">Ingresos</th></tr>
        @foreach ($datos['autoresVendidos'] as $i => $a)
            <tr><td class="centro">{{ $i + 1 }}</td><td><strong>{{ $a['nombre'] }}</strong></td><td class="der">{{ $a['unidades'] }}</td><td class="der precio">L {{ number_format($a['ingresos'], 2) }}</td></tr>
        @endforeach
    </table>
@endif

<h2>Autores más leídos <small>licencias digitales activas del período</small></h2>
@if ($datos['autoresLeidos']->isEmpty())
    <p class="vacio">Sin lecturas en el período.</p>
@else
    <table class="datos">
        <tr><th class="centro" style="width:5%">#</th><th>Autor</th><th class="der">Lectores</th><th class="der">Terminados</th><th class="der">Avance promedio</th><th style="width:28%">Avance</th></tr>
        @foreach ($datos['autoresLeidos'] as $i => $a)
            <tr>
                <td class="centro">{{ $i + 1 }}</td><td><strong>{{ $a['nombre'] }}</strong></td>
                <td class="der">{{ $a['licencias'] }}</td><td class="der">{{ $a['terminados'] }}</td><td class="der">{{ $a['avance'] }} %</td>
                <td><div class="barra"><div style="width: {{ min(100, $a['avance']) }}%"></div></div></td>
            </tr>
        @endforeach
    </table>
    <p class="nota">Licencias activas: {{ $l['total'] }} · sin iniciar {{ $l['sinIniciar'] }} · en progreso {{ $l['enProgreso'] }} · terminadas {{ $l['terminados'] }}.</p>
@endif
