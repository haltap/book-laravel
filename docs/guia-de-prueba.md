# Demostración guiada de B.O.O.K. (administrador y cliente)

Una sola historia de principio a fin: usted da de alta un proveedor y un libro en sus dos ediciones,
un cliente lo espera y lo compra, y usted lo surte, lo factura y lo entrega.
Haga los actos en orden. Duración aproximada: 40 minutos.

## Preparación

1. Encienda MariaDB (puerto 3307).
2. En la carpeta `book` ejecute `php artisan serve --port=8765`.
3. **Ventana A (normal):** `http://localhost:8765/login` como `admin@book.test`.
4. **Ventana B (privada o de incógnito):** `http://localhost:8765`, sin sesión. Aquí será el cliente.
5. Las contraseñas de demostración están en el `README.md`.
6. Tenga un **correo suyo**, una foto para el perfil (hasta 2 MB) y el archivo `docs/demo/libro-de-ejemplo.pdf`.

En cada paso, **✔** indica lo que debe ver.

---

## Acto 1 · Administrador prepara el catálogo (ventana A)

### 1.1 Proveedor
**Catálogos → Proveedores → Agregar proveedor**

| Campo | Escriba |
|---|---|
| Código | `PRV-DEMO` |
| Nombre o razón social | `Distribuidora Golfo` |
| RTN | `05019999000017` |
| Persona de contacto | `Ana Reyes` |
| Teléfono | `2782-0000` |
| Ciudad | `Choluteca` |

- [ ] Guardar. ✔ Aparece su ficha.

### 1.2 Libro físico, agotado a propósito
**Catálogos → Libros → Agregar libro**

| Campo | Escriba |
|---|---|
| ISBN | déjelo vacío |
| Título | `El faro de Amapala` |
| Categoría | Literatura hondureña |
| Formato | **Físico** |
| Precio de venta | `200` |
| Editorial nueva | `Editorial Demo` |
| Año / Páginas | `2026` / `120` |
| Existencias iniciales | `0` |
| Autor nuevo | `Marina Demo` |
| Portada | cualquier imagen suya (opcional) |

- [ ] Guardar. ✔ La ficha dice que está agotado y tiene un ISBN generado.

### 1.3 Edición digital vinculada
**Agregar libro** otra vez, con el mismo título, categoría y autora (ya aparece en la lista).

| Campo | Escriba |
|---|---|
| Formato | **Digital** |
| Vincular con la otra edición | El faro de Amapala · Físico |
| Precio de venta | `120` |
| Archivo del libro | `libro-de-ejemplo.pdf` |

- [ ] ✔ En «Vincular» **solo** aparecen ediciones impresas.
- [ ] Guardar. ✔ En la tienda, la ficha permite cambiar entre la edición impresa y la digital.

---

## Acto 2 · El cliente llega (ventana B)

- [ ] **Registrarse** con su correo, su foto y una contraseña. ✔ Le llega el correo de confirmación.
- [ ] Abra el enlace del correo **en la ventana B**.
- [ ] Busque `faro` en el catálogo y abra la edición **física**.
- [ ] **Guardar en favoritos**. ✔ Aparece en el icono del corazón y en Estantería.
- [ ] **Avisarme cuando haya existencias**. ✔ Confirma que está en la lista de deseados.

---

## Acto 3 · Reposición de inventario (ventana A)

- [ ] **Favoritos y deseados.** ✔ Están las dos solicitudes de su cliente.
- [ ] **Reposición** → entrada nueva:

| Campo | Escriba |
|---|---|
| Proveedor | Distribuidora Golfo |
| Documento del proveedor | `FAC-PROV-001` |
| Libro recibido | El faro de Amapala |
| Cantidad recibida | `10` |
| Costo unitario | `110` |
| Fecha de recepción | hoy |

- [ ] **Guardar borrador**. ✔ El libro sigue en 0.
- [ ] **Confirmar entrada**. ✔ El libro pasa a **10** existencias.
- [ ] ✔ Le llega el correo «ya está disponible» y la solicitud de espera queda notificada.

---

## Acto 4 · El cliente compra en la tienda (ventana B)

- [ ] Abra la edición **digital** → **Agregar versión digital** → carrito → **Hacer pedido**.
- [ ] Pague con tarjeta `4000 0000 0000 0002`, vence `08/29`, código `123`. ✔ «Pago rechazado».
- [ ] Pague con `4242 4242 4242 4242` (en «Nombre en la tarjeta» escriba cualquiera). ✔ Total **L 138.00** y pago aprobado.
- [ ] **Biblioteca → Leer ahora.** Avance dos páginas, salga y vuelva. ✔ Recuerda la página.
- [ ] **Pedidos** y **Estantería**. ✔ Están su pedido y su factura.

---

## Acto 5 · Orden de venta y factura (ventana A)

- [ ] **Órdenes de venta** → orden nueva. Cliente: el suyo. Dirección: `Barrio El Centro, Choluteca`.
      Libro: El faro de Amapala, modalidad física, cantidad `2`.
- [ ] ✔ Resumen: subtotal L 400.00, ISV L 60.00, total **L 460.00**. **Crear orden**.
- [ ] **Confirmar**. ✔ El libro baja de 10 a **8**.
- [ ] **Emitir factura** con método **efectivo** y descuento `0`.
- [ ] **Cobrar en efectivo** con `500`. ✔ Factura pagada y cambio de **L 40.00**.
- [ ] En **Favoritos y deseados**, ✔ las solicitudes de ese libro físico dicen que ya se compró.
- [ ] Vuelva a la orden: **Marcar enviada** y luego **Marcar entregada**.
- [ ] Ventana B → **Pedidos**. ✔ El avance muestra «Entregada».

---

## Acto 6 · Casos que deben fallar o devolverse (ventana A)

- [ ] Orden de `50` unidades del mismo libro → **Confirmar**. ✔ «Existencias insuficientes».
      Después elimínela.
- [ ] Orden de `1` unidad → **Confirmar** (quedan 7) → **Emitir factura** → **Anular** con motivo
      `Prueba de anulación`. ✔ La orden queda cancelada y el libro vuelve a **8**.
- [ ] Ventana B: pida 1 físico, pulse **Pagar después** y en **Pedidos** → **Cancelar pedido**.
      ✔ Queda cancelado sin cobro.

---

## Acto 7 · Licencia de lectura (ventana A)

- [ ] **Licencias.** ✔ Existe la licencia que nació al pagar en el acto 4.
- [ ] Ábrala y pulse **Revocar**. Ventana B: ✔ ya no puede leer el libro.
- [ ] **Reactivar**. Ventana B: ✔ vuelve a leerlo.

---

## Acto 8 · Resultados (ventana A)

- [ ] **Inicio.** ✔ Cambiaron las ventas del mes y «Libros más vendidos».
- [ ] **Reportes:** filtre por formato físico y digital, abra la tabla de datos y descargue un PDF y el CSV.
- [ ] **Catálogos → Clientes:** abra el suyo. ✔ Foto, pedidos y compras.

---

## Acto 9 · Cierre

- [ ] Ventana A: en **Libros**, elimine la edición **digital**. ✔ Sale de la tienda.
- [ ] Ventana B: **Biblioteca**. ✔ Su cliente la conserva en «Históricos».
- [ ] Ventana B: escriba `http://localhost:8765/inicio`. ✔ Acceso denegado.
- [ ] Reduzca la ventana a tamaño de teléfono y revise catálogo, carrito y menú.
- [ ] Cambie entre modo claro y oscuro en las dos ventanas.
- [ ] Cierre sesión en ambas.

---

## Si algo falla

Anote el acto y el paso, qué esperaba, qué salió y una captura.
