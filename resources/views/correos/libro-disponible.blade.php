@extends('correos.base')
@section('asunto', 'Su libro ya está disponible')
@section('previa', 'Un libro de su lista de deseados volvió a estar disponible.')
@section('sello', 'De vuelta en estantería')
@section('contenido')
    @php
        $libro = $seguimiento->libro;
        $primerNombre = \Illuminate\Support\Str::before($seguimiento->cliente->nombreCompleto.' ', ' ');
        $quedan = (int) $libro->existenciasFisicas;
    @endphp
    <h1 class="titular" style="font-family:Georgia,'Times New Roman',serif;font-weight:normal;font-size:33px;line-height:1.2;margin:0 0 12px;color:#21422B">{{ $primerNombre }}, el libro que deseaba regresó</h1>
    <p style="font-size:15px;line-height:1.65;margin:0 0 24px;color:#3d4f40">Un libro de su lista de deseados volvió a estar disponible.</p>

    {{-- El libro, de pie sobre la repisa --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#F2E8CF" style="background:#F2E8CF;border-radius:12px 12px 0 0">
        <tr><td align="center" valign="bottom" style="padding:26px 20px 0;font-size:0;line-height:0">
            @if ($rutaPortada)
                <img src="{{ $message->embed($rutaPortada) }}" alt="Portada de {{ $libro->titulo }}" width="150" style="display:block;width:150px;height:auto;margin:0 auto;border-radius:2px 6px 6px 2px;border-left:6px solid #21422B;box-shadow:8px 4px 14px rgba(60,40,20,.35)">
            @else
                <table role="presentation" cellpadding="0" cellspacing="0" align="center"><tr><td width="150" height="215" align="center" bgcolor="#386641" style="width:150px;height:215px;background:#386641;border-left:6px solid #21422B;font-family:Georgia,serif;font-size:17px;line-height:1.35;color:#F2E8CF;padding:0 10px">{{ $libro->titulo }}</td></tr></table>
            @endif
        </td></tr>
    </table>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr><td height="10" bgcolor="#B08968" style="height:10px;background:#B08968;font-size:0;line-height:0">&nbsp;</td></tr>
        <tr><td height="4" bgcolor="#7C5A42" style="height:4px;background:#7C5A42;font-size:0;line-height:0">&nbsp;</td></tr>
    </table>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 24px">
        <tr><td align="center" style="padding:20px 10px 16px">
            <span style="display:block;font-family:Georgia,'Times New Roman',serif;font-size:23px;line-height:1.3;color:#21422B">{{ $libro->titulo }}</span>
            @if ($libro->autores->isNotEmpty())<span style="display:block;margin-top:4px;font-family:Georgia,serif;font-style:italic;font-size:14px;color:#5b6a5d">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</span>@endif
            <span style="display:inline-block;margin-top:14px;padding:7px 18px;background:#21422B;border-radius:4px;font-size:18px;font-weight:bold;color:#FFFDF6">L {{ number_format($libro->precioVenta, 2) }}</span>
            @if ($quedan > 0)<span style="display:block;margin-top:10px;font-size:13px;font-weight:bold;color:#A8472F">{{ $quedan === 1 ? 'Queda 1 ejemplar' : "Quedan {$quedan} ejemplares" }}</span>@endif
        </td></tr>
    </table>

    <table role="presentation" align="center" cellpadding="0" cellspacing="0" class="boton" style="margin:0 auto"><tr><td align="center">
        @include('correos._boton', ['url' => route('tienda.show', $libro->libroId), 'texto' => 'Ver el libro y comprarlo'])
    </td></tr></table>

    {{-- Ficha de catálogo --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-top:2px solid #B85C3E;font-family:'Courier New',monospace;font-size:12px;color:#5b6a5d">
        <tr><td style="padding:8px 0;border-bottom:1px solid #D8C9A0">ISBN</td><td align="right" style="padding:8px 0;border-bottom:1px solid #D8C9A0">{{ $libro->isbn }}</td></tr>
        <tr><td style="padding:8px 0;border-bottom:1px solid #D8C9A0">SOLICITUD</td><td align="right" style="padding:8px 0;border-bottom:1px solid #D8C9A0">{{ $seguimiento->codigoSolicitud }}</td></tr>
    </table>
    <p style="font-size:12px;line-height:1.65;color:#6b6a58;margin:14px 0 0">Las existencias son limitadas. Su solicitud queda marcada como notificada.</p>
@endsection
