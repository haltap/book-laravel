Bienvenido, {{ $usuario->name }}

Su cuenta en {{ config('app.name') }} fue creada. Usuario: {{ $usuario->email }}
(la contraseña es la que eligió; nunca se envía por correo).

Confirme su correo para poder comprar:
{{ $enlace }}

El enlace vence en 60 minutos. Si usted no creó la cuenta, ignore este mensaje.
