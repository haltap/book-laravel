@php $inv = $datos['inventario']; @endphp
<h2>Inventario: agotados y stock bajo <small>libros físicos con {{ \App\Models\Libro::POCAS_UNIDADES }} unidades o menos</small></h2>
<table class="kpis">
    <tr>
        <td><b>Agotados</b><strong>{{ $inv['agotados']->count() }}</strong></td>
        <td><b>Stock bajo</b><strong>{{ $inv['bajos']->count() }}</strong></td>
        <td><b>Clientes esperando</b><strong>{{ $espera->sum('pendientes') }}</strong></td>
        <td><b>Agotados sin pedir</b><strong>{{ $espera->filter(fn ($f) => $f['libro']->existenciasFisicas === 0 && ! $f['reposicionId'])->count() }}</strong></td>
    </tr>
</table>

@foreach ([['Agotados', $inv['agotados'], 'rojo'], ['Stock bajo', $inv['bajos'], 'tierra']] as [$nombre, $libros, $clase])
    <h2>{{ $nombre }}</h2>
    @if ($libros->isEmpty())
        <p class="vacio">Ningún libro en esta situación.</p>
    @else
        <table class="datos">
            <tr><th>Título</th><th>ISBN</th><th>Categoría</th><th class="der">Existencias</th></tr>
            @foreach ($libros as $libro)
                <tr><td><strong>{{ $libro->titulo }}</strong></td><td>{{ $libro->isbn }}</td><td>{{ $libro->categoria?->nombre }}</td><td class="der"><span class="pill {{ $clase }}">{{ $libro->existenciasFisicas }}</span></td></tr>
            @endforeach
        </table>
    @endif
@endforeach

<h2>Demanda en lista de deseados <small>qué reponer primero</small></h2>
@if ($espera->isEmpty())
    <p class="vacio">No hay clientes en lista de deseados.</p>
@else
    <table class="datos">
        <tr><th class="centro" style="width:5%">#</th><th>Título</th><th class="der">Pendientes</th><th class="der">Notificados</th><th class="der">Existencias</th><th>Desde</th><th>Reposición</th></tr>
        @foreach ($espera as $i => $f)
            <tr>
                <td class="centro">{{ $i + 1 }}</td>
                <td><strong>{{ $f['libro']->titulo }}</strong></td>
                <td class="der">{{ $f['pendientes'] }}</td>
                <td class="der">{{ $f['notificados'] }}</td>
                <td class="der">{{ $f['libro']->existenciasFisicas }}</td>
                <td>{{ $f['masAntigua']->format('d/m/Y') }}</td>
                <td>@if ($f['reposicionId'])<span class="pill tierra">En borrador</span>@elseif ($f['libro']->existenciasFisicas === 0)<span class="pill rojo">Sin pedir</span>@else — @endif</td>
            </tr>
        @endforeach
    </table>
    <p class="nota">Use este listado para priorizar compras a proveedores: los libros arriba acumulan más clientes pendientes de aviso.</p>
@endif
