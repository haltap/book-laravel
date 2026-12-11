Hola, {{ $seguimiento->cliente->nombreCompleto }}

«{{ $seguimiento->libro->titulo }}» volvió a estar disponible.
Precio: L {{ number_format($seguimiento->libro->precioVenta, 2) }} · ISBN {{ $seguimiento->libro->isbn }}
Solicitud {{ $seguimiento->codigoSolicitud }}

Véalo aquí: {{ route('tienda.show', $seguimiento->libro->libroId) }}
Las existencias son limitadas.
