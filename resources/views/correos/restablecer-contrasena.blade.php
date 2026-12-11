@extends('correos.base')
@section('asunto', 'Restablezca su contraseña')
@section('previa', 'Elija una contraseña nueva para su cuenta de B.O.O.K.')
@section('contenido')
    <h1 style="font-size:22px;margin:0 0 10px;color:#386641">Hola, {{ $usuario->name }}</h1>
    <p style="font-size:15px;line-height:1.6;margin:0 0 16px">Recibimos una solicitud para cambiar la contraseña de su cuenta.</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F4F7E8;border-left:4px solid #B08968;border-radius:6px;margin:0 0 22px">
        <tr><td style="padding:12px 16px;font-size:14px;line-height:1.6"><strong>Cuenta:</strong> {{ $usuario->email }}<br>El enlace vence en 60 minutos y sirve una sola vez.</td></tr>
    </table>
    <table role="presentation" class="boton" cellpadding="0" cellspacing="0" style="margin:0 0 20px"><tr><td style="background:#386641;border-radius:8px">
        <a href="{{ $enlace }}" style="display:inline-block;padding:14px 24px;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px">Elegir una contraseña nueva</a>
    </td></tr></table>
    <p style="font-size:13px;color:#4f5f52;margin:0 0 6px">Si usted no lo pidió, ignore este mensaje: su contraseña actual sigue siendo válida.</p>
    <p style="font-size:12px;color:#6b7a6d;margin:0;word-break:break-all">¿El botón no funciona? Copie esta dirección: {{ $enlace }}</p>
@endsection
