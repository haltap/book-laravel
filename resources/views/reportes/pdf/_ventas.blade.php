@php $t = $datos['totales']; $maxMes = max(1, $datos['meses']->max('total')); @endphp
<h2>Ventas e ingresos <small>facturas pagadas del período</small></h2>
<table class="kpis">
    <tr>
        <td><b>Ingresos</b><strong>L {{ number_format($t['ingresos'], 2) }}</strong></td>
        <td><b>Unidades vendidas</b><strong>{{ number_format($t['unidades']) }}</strong></td>
        <td><b>Facturas pagadas</b><strong>{{ number_format($t['facturas']) }}</strong></td>
        <td><b>Ticket promedio</b><strong>L {{ number_format($t['facturas'] ? $t['ingresos'] / $t['facturas'] : 0, 2) }}</strong></td>
    </tr>
</table>
<table class="datos" style="margin-top:8px">
    <tr><th>Formato</th><th class="der">Ingresos</th><th class="der">% del total</th><th style="width:35%">Participación</th></tr>
    @foreach ([['Físico', $t['fisico'], 'tierra'], ['Digital', $t['digital'], '']] as [$nombre, $monto, $clase])
        @php $pct = $t['ingresos'] > 0 ? $monto / $t['ingresos'] * 100 : 0; @endphp
        <tr><td>{{ $nombre }}</td><td class="der precio">L {{ number_format($monto, 2) }}</td><td class="der">{{ number_format($pct, 1) }} %</td><td><div class="barra"><div class="{{ $clase }}" style="width: {{ round($pct) }}%"></div></div></td></tr>
    @endforeach
</table>

<h2>Evolución mensual</h2>
<table class="datos">
    <tr><th>Mes</th><th class="der">Físico</th><th class="der">Digital</th><th class="der">Total</th><th class="der">Uds. fís.</th><th class="der">Uds. dig.</th><th style="width:24%">Total</th></tr>
    @foreach ($datos['meses'] as $m)
        <tr>
            <td>{{ $m['etiqueta'] }}</td>
            <td class="der">L {{ number_format($m['fisico'], 2) }}</td>
            <td class="der">L {{ number_format($m['digital'], 2) }}</td>
            <td class="der precio">L {{ number_format($m['total'], 2) }}</td>
            <td class="der">{{ $m['unidadesFisico'] }}</td>
            <td class="der">{{ $m['unidadesDigital'] }}</td>
            <td><div class="barra"><div style="width: {{ round($m['total'] / $maxMes * 100) }}%"></div></div></td>
        </tr>
    @endforeach
</table>
