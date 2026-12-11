@extends('correos.base')
@section('asunto', 'Su libro ya está disponible')
@section('previa', 'Su libro en espera volvió a nuestro inventario.')
@section('contenido')
    @php $libro = $seguimiento->libro; @endphp
    <h1 style="font-size:22px;margin:0 0 10px;color:#386641">Buenas noticias, {{ $seguimiento->cliente->nombreCompleto }}</h1>
    <p style="font-size:15px;line-height:1.6;margin:0 0 18px">El libro que esperaba volvió a nuestro inventario.</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F4F7E8;border:1px solid #DCE8B4;border-radius:8px;margin:0 0 22px">
        <tr>
            @if ($rutaPortada)
                <td width="96" valign="top" style="padding:14px 0 14px 14px"><img src="{{ $message->embed($rutaPortada) }}" alt="Portada de {{ $libro->titulo }}" width="82" style="display:block;width:82px;height:auto;border-radius:4px;border:1px solid #DCE8B4"></td>
            @endif
            <td valign="top" style="padding:14px 16px">
                <p style="margin:0 0 4px;font-size:17px;font-weight:bold;color:#1F3A26">{{ $libro->titulo }}</p>
                @if ($libro->autores->isNotEmpty())<p style="margin:0 0 6px;font-size:13px;color:#4f5f52">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</p>@endif
                <p style="margin:0 0 6px;font-size:16px;font-weight:bold;color:#B08968">L {{ number_format($libro->precioVenta, 2) }}</p>
                <p style="margin:0;font-size:12px;color:#4f5f52">ISBN {{ $libro->isbn }} · Solicitud {{ $seguimiento->codigoSolicitud }}</p>
            </td>
        </tr>
    </table>
    <table role="presentation" class="boton" cellpadding="0" cellspacing="0" style="margin:0 0 20px"><tr><td style="background:#386641;border-radius:8px">
        <a href="{{ route('tienda.show', $libro->libroId) }}" style="display:inline-block;padding:14px 24px;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px">Ver el libro y comprarlo</a>
    </td></tr></table>
    <p style="font-size:13px;color:#4f5f52;margin:0">Las existencias son limitadas. Su solicitud queda marcada como notificada.</p>
@endsection
