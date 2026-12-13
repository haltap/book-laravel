@extends('correos.base')
@section('asunto', 'Su libro ya está disponible')
@section('previa', 'Un libro de su lista de deseados volvió a estar disponible.')
@section('contenido')
    @php $libro = $seguimiento->libro; @endphp
    <h1 style="font-family:Georgia,'Times New Roman',serif;font-size:26px;line-height:1.25;margin:0 0 12px;color:#386641">Buenas noticias, {{ $seguimiento->cliente->nombreCompleto }}</h1>
    <p style="font-size:15px;line-height:1.6;margin:0 0 18px">Un libro de su lista de deseados volvió a estar disponible.</p>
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
    @include('correos._boton', ['url' => route('tienda.show', $libro->libroId), 'texto' => 'Ver el libro y comprarlo'])
    <p style="font-size:13px;color:#4f5f52;margin:0">Las existencias son limitadas. Su solicitud queda marcada como notificada.</p>
@endsection
