@php $maxCat = max(1, $datos['categorias']->max('ingresos')); @endphp
<h2>Libros más vendidos <small>ranking por unidades</small></h2>
@if ($datos['libros']->isEmpty())
    <p class="vacio">Sin ventas en el período.</p>
@else
    <table class="datos">
        <tr><th class="centro" style="width:5%">#</th><th>Título</th><th>Formato</th><th class="der">Unidades</th><th class="der">Ingresos</th><th class="der">Existencias</th></tr>
        @foreach ($datos['libros'] as $i => $libro)
            <tr>
                <td class="centro">{{ $i + 1 }}</td>
                <td><strong>{{ $libro['titulo'] }}</strong></td>
                <td><span class="pill">{{ $libro['formato'] }}</span></td>
                <td class="der">{{ $libro['unidades'] }}</td>
                <td class="der precio">L {{ number_format($libro['ingresos'], 2) }}</td>
                <td class="der">{{ $libro['existencias'] === null ? 'Digital' : $libro['existencias'] }}</td>
            </tr>
        @endforeach
    </table>
@endif

<h2>Géneros (categorías) más vendidos</h2>
@if ($datos['categorias']->isEmpty())
    <p class="vacio">Sin ventas en el período.</p>
@else
    <table class="datos">
        <tr><th class="centro" style="width:5%">#</th><th>Categoría</th><th class="der">Unidades</th><th class="der">Ingresos</th><th style="width:30%">Ingresos</th></tr>
        @foreach ($datos['categorias'] as $i => $c)
            <tr>
                <td class="centro">{{ $i + 1 }}</td>
                <td><strong>{{ $c['nombre'] }}</strong></td>
                <td class="der">{{ $c['unidades'] }}</td>
                <td class="der precio">L {{ number_format($c['ingresos'], 2) }}</td>
                <td><div class="barra"><div class="tierra" style="width: {{ round($c['ingresos'] / $maxCat * 100) }}%"></div></div></td>
            </tr>
        @endforeach
    </table>
@endif
