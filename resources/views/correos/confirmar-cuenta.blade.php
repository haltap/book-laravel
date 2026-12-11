@extends('correos.base')
@section('asunto', 'Confirme su cuenta')
@section('previa', 'Confirme su correo para poder comprar en B.O.O.K.')
@section('contenido')
    @if ($rutaFoto)
        <img src="{{ $message->embed($rutaFoto) }}" alt="Su foto de perfil" width="72" height="72" style="display:block;margin:0 0 16px;border-radius:36px;border:3px solid #DCE8B4">
    @endif
    <h1 style="font-size:22px;margin:0 0 10px;color:#386641">Bienvenido, {{ $usuario->name }}</h1>
    <p style="font-size:15px;line-height:1.6;margin:0 0 16px">Su cuenta fue creada. Confirme su correo para poder comprar libros físicos y digitales.</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F4F7E8;border-left:4px solid #A7C957;border-radius:6px;margin:0 0 22px">
        <tr><td style="padding:12px 16px;font-size:14px;line-height:1.6">
            <strong>Usuario:</strong> {{ $usuario->email }}<br>
            <strong>Contraseña:</strong> la que eligió al registrarse (nunca se envía por correo).
        </td></tr>
    </table>
    <table role="presentation" class="boton" cellpadding="0" cellspacing="0" style="margin:0 0 20px"><tr><td style="background:#386641;border-radius:8px">
        <a href="{{ $enlace }}" style="display:inline-block;padding:14px 24px;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px">Confirmar mi cuenta</a>
    </td></tr></table>
    <p style="font-size:13px;color:#4f5f52;margin:0 0 6px">El enlace vence en 60 minutos.</p>
    <p style="font-size:12px;color:#6b7a6d;margin:0;word-break:break-all">¿El botón no funciona? Copie esta dirección: {{ $enlace }}</p>
@endsection
