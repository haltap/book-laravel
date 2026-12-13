{{ $usuario->name }}, solo falta un paso.

Confirme que este correo es suyo. Al abrir el enlace entrará al catálogo con su sesión ya iniciada:
{{ $enlace }}

Su cuenta
Usuario: {{ $usuario->email }}
@if ($usuario->telefono)
Teléfono: {{ $usuario->telefono }}
@endif
Contraseña: la que eligió al registrarse (nunca se envía por correo).

Con su cuenta confirmada podrá comprar libros impresos, leer ediciones digitales,
guardar favoritos y recibir aviso cuando vuelva un libro agotado.

El enlace vence en 60 minutos y sirve una sola vez. Si usted no creó la cuenta, ignore este mensaje.
