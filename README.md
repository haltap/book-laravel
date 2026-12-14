# B.O.O.K. — Biblioteca Online de Obras y Kiosco Digital

Sistema web de venta y facturación de libros físicos y digitales, reposición de inventario,
lectura virtual protegida y lista de deseados con aviso por correo. Proyecto final de ISC-305
Programación Web (UNAH Campus Choluteca).

## Problema que resuelve

Una librería que vende libros impresos y digitales necesita controlar en un solo lugar lo que hoy
suele llevarse por separado y a mano:

- **Pedidos y facturación:** evitar ventas sin existencias, cálculos de ISV hechos a mano y
  numeración de facturas repetida.
- **Inventario:** saber qué está agotado y registrar lo que entra de cada proveedor.
- **Libros digitales:** entregar la lectura solo a quien la pagó, sin repartir el archivo.
- **Clientes interesados:** avisar a quien espera un libro agotado cuando vuelve a haber ejemplares.

B.O.O.K. reúne esos procesos: cada venta descuenta existencias, cada pago activa su licencia de
lectura y cada reposición avisa a la lista de deseados.

Los **cinco módulos** principales son: órdenes de venta, facturación, reposición de inventario,
licencias de lectura, y favoritos y lista de deseados. Los complementan seis catálogos: libros,
categorías, autores, etiquetas, clientes y proveedores.

**Sitio publicado:** <https://mibookhaltap.duckdns.org>

## Requisitos

- PHP 8.3 o superior y Composer
- MySQL 8.0.16+ o MariaDB 10.4+ (probado con MariaDB 10.11 de XAMPP en el puerto 3307)
- Node.js y npm (Tailwind CSS 4 con Vite)

## Instalación local

```bash
composer install
cp .env.example .env          # ajuste DB_PORT/DB_PASSWORD; zona horaria America/Tegucigalpa
php artisan key:generate
php artisan migrate --seed    # crea todas las tablas y carga catálogos y datos de demostración
npm install
npm run build                 # o: npm run dev
php artisan serve
```

Para reconstruir la base desde cero (borra todos los datos de `book_db`):
`php artisan migrate:fresh --seed`.

### Credenciales de demostración

| Correo | Contraseña | Tipo |
|---|---|---|
| `admin@book.test` | `Admin123*` | Personal (administración y API) |
| `cliente@book.test` | `Cliente123*` | Cliente de la tienda |

Solo se crean fuera de producción (`UsuarioDemoSeeder`, `ClienteDemoSeeder`).

## Tienda y cuentas de cliente

- **Sin sesión** se ve el catálogo (`/`) y cada libro (`/tienda/{id}`), con búsqueda, filtros y orden.
- **Para agregar al carrito o comprar** hay que iniciar sesión; al entrar se regresa al mismo libro.
- **Registro** (`/registro`): nombre, correo (es el usuario), contraseña e imagen (JPG, PNG o WebP,
  máximo 2 MB, guardada en disco privado). Llega un correo con la imagen, el usuario y un enlace de
  confirmación de 60 minutos. La contraseña **no** se envía por correo.
- Hasta confirmar el correo no se puede comprar. Al confirmarlo se crea la ficha de cliente (o se
  enlaza la que ya tenía ese correo).
- **Pedido:** el carrito genera una orden de venta **pendiente**; el personal la confirma y factura.
  El cliente la sigue en **Mis pedidos**.
- **Roles** (`users.rol`): `ADMIN` entra a los módulos y a la API; `CLIENTE` solo a la tienda (recibe 403
  en lo demás). El registro siempre crea clientes.

### Mi estantería (`/mi-estanteria`)

Cada cliente con el correo confirmado ve solo lo suyo:

- **Libros digitales** pagados, con lector protegido y avance de lectura.
- **Facturas**, que puede imprimir o guardar como PDF desde el navegador.
- **Favoritos y lista de deseados:** se agregan desde la ficha del libro («Avisarme cuando haya
  existencias» aparece si está agotado).

### Cuenta del cliente

- **¿Olvidó su contraseña?** (en el login): enlace por correo de un solo uso, válido 60 minutos.
- **Mi cuenta** (`/mi-cuenta`): nombre, teléfono, dirección, imagen y contraseña. El correo no cambia.
- Si un visitante pulsa agregar o guardar, la acción se completa al iniciar sesión.
- Al cerrar sesión, el cliente vuelve al catálogo y el personal al inicio de sesión.

### Carrito desplegable

La página `/carrito` muestra cada libro sobre una repisa, con su etiqueta de precio, y el pedido
dentro de la bolsa de la librería con el detalle y el total.

El icono de la bolsa abre un panel lateral sin salir de la página: cantidades, eliminar,
subtotal, «Finalizar compra» e «Ir al carrito completo». Sin JavaScript, los mismos botones
llevan a `/carrito`. Las cantidades se validan en el servidor contra las existencias.

### Biblioteca digital y lector

- **Biblioteca** (`/mi-biblioteca`): los libros digitales pagados y, aparte, los pedidos que esperan pago.
- **Ficha del título:** portada, sinopsis, avance y contenido en grupos de 10 páginas.
- **Lector:** PDF.js con páginas, zoom, tema claro u oscuro y avance que se guarda solo. La lista
  para saltar va siempre de 10 en 10 (**Páginas 1 a 10**, **11 a 20**…), sin depender del PDF.
- **Una licencia por libro:** lo digital se compra de a uno, y no se puede pedir dos veces ni
  volver a comprar lo que ya está en la biblioteca.
- La sinopsis se escribe en Catálogos → Libros.

Después de actualizar el código: `php artisan migrate`, `npm install` y `npm run build`. El lector
usa un archivo `.mjs`; el servidor web debe entregarlo como JavaScript.

### Agregar libros (administrador)

En **Catálogos → Libros → Agregar**, el formulario pide datos según el formato:

- **Físico:** existencias iniciales.
- **Digital:** el archivo PDF del libro (hasta 700 MB), obligatorio.
- **Híbrido:** ambos.

La **portada** (JPG, PNG o WebP, hasta 5 MB) es opcional; sin imagen se muestra una ilustrada.

- **Sagas:** la edición impresa y la digital numeran sus tomos por separado, así el tomo 1 puede
  existir en ambas y vincularse entre sí. La ficha lista cada tomo una sola vez.
- **Errores del formulario:** la portada y el PDF ya elegidos se conservan; basta corregir el dato
  y guardar.
- **Barra de progreso:** al guardar con un PDF se muestra el avance de la subida.

Para subir archivos grandes, PHP necesita `upload_max_filesize=700M` y `post_max_size=720M`.
Con Apache (XAMPP) ya van en `public/.htaccess`.

### Catálogo, filtros y pago de prueba

- **Filtros del catálogo:** búsqueda (título, autor, editorial, ISBN), categoría, formato, disponibilidad
  (incluye «Ya en mi biblioteca»), rango de precio, año y orden. Trabajan juntos, se muestran como
  «Filtros activos» y se conservan al paginar. La biblioteca digital también se filtra.
- **Libros físicos:** guardan editorial, año y páginas (obligatorios si el formato incluye lo físico).
- **Pago con tarjeta de prueba:** al finalizar la compra se paga en `/pagar/{pedido}`. No hay cobro real
  ni se guarda el número de tarjeta. `4242 4242 4242 4242` se aprueba; `4000 0000 0000 0002` se
  rechaza; `4000 0000 0000 9995` simula fondos insuficientes. Un pago aprobado confirma, factura y
  paga el pedido (y activa lo digital). «Pagar después» deja el pedido pendiente.
- **Panel del administrador:** ventas por mes y libros más vendidos (físicos y digitales).
- **Miniaturas:** al subir una portada se genera una miniatura; `php artisan portadas:miniaturas`
  las crea para las portadas ya cargadas (requiere la extensión `gd` de PHP).
- **Seguridad:** contraseñas de 10 o más caracteres con mayúsculas, minúsculas y números; cinco
  intentos fallidos bloquean la cuenta unos minutos.
- **Pruebas en XAMPP:** ver [docs/GUIA_PRUEBAS_XAMPP.md](docs/GUIA_PRUEBAS_XAMPP.md).

### Envío real de correos

Con `MAIL_MAILER=log` (valor por defecto) el correo queda en `storage/logs/laravel.log`. Para que
llegue al buzón, configure en `.env` los datos SMTP de su proveedor (`MAIL_MAILER=smtp`,
`MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`) y ajuste `APP_URL`
para que el enlace apunte a su sitio.

## Bienvenida

Al abrir el login se muestra una animación de unos 6 segundos con **B.O.O.K.** Las letras suben
una a una y las O se llenan de coral; desde ese momento las dos O son **ojos** que siguen a
**Folio**, un libro de tapa dura (personaje original del proyecto). Folio entra caminando, se
detiene a mirar la palabra, sube de un salto a la B y camina por encima, se asoma al borde, da una
voltereta hasta la primera O y hace equilibrio, salta por encima de la otra O hasta la K, se
desliza por su pierna, salta el último punto y hace una reverencia; al final las O miran al
público y una de ellas **guiña**. Cada acción usa estiramiento y aplastamiento, y las letras
reaccionan cuando él las pisa.

- Archivos: `resources/views/components/splash.blade.php` (letras y personaje en SVG),
  `resources/js/splash.js` (recorrido, medido en la página para cualquier tamaño de pantalla) y
  `resources/css/app.css` (letras, colores y fundido).
- Se muestra una vez por sesión del navegador y se salta con un clic o cualquier tecla.
- Sin JavaScript se ven las letras sin el personaje; con «reducir movimiento» del sistema
  queda un fundido corto.

## Módulos

Todos los listados tienen búsqueda (`q`), al menos un filtro, paginación en el servidor
(`per_page` 10, 15, 25 o 50) que conserva los criterios, botón **Limpiar** y mensaje cuando no
hay resultados. La tabla se actualiza sin recargar la página (300 ms después de escribir) y
sigue funcionando sin JavaScript.

Detalles de uso comunes a los módulos:

- **Volver sin perder filtros:** desde un detalle o formulario, la ruta de navegación, **Cancelar** y
  **Eliminar** regresan al listado con la búsqueda y los filtros que tenía (`app/Support/Listado.php`).
- **Existencias claras** al elegir un libro: agotado, pocas unidades (3 o menos), cantidad o solo digital.
- **Sin doble envío:** al guardar, el botón se bloquea y muestra «Procesando…».

### 1. Órdenes de venta (`/ordenes`, `/api/ordenes`)

Pedidos de libros en modalidad física o digital.

- **Ciclo:** PENDIENTE → CONFIRMADA → FACTURADA → ENVIADA → ENTREGADA; PENDIENTE o CONFIRMADA → CANCELADA.
- **Confirmar** descuenta existencias físicas (se rechaza si no alcanzan); **cancelar** las devuelve.
- La modalidad debe ser compatible con el formato del libro; los digitales llevan cantidad 1.
- Solo se edita una orden PENDIENTE. **Eliminar** (borrado suave) se permite en cualquier estado: borra
  también sus facturas, devuelve los ejemplares al inventario y quita el acceso a lo digital.
- Número correlativo `ORD-00000001`; el total lo suma la base de datos desde las líneas.
- **Búsqueda:** número de orden, cliente o título del libro. **Filtros:** estado, modalidad y rango de fechas.
- Reglas en `app/Services/OrdenVentaService.php`; listado en `app/Queries/OrdenVentaQuery.php`.
- El detalle muestra el recorrido del pedido, los libros del paquete y la guía de envío.
- Demostración: 40 órdenes (`OrdenesVentaSeeder`) creadas con el mismo servicio.

### 2. Facturación (`/facturas`, `/api/facturas`)

Facturas fiscales con ISV del 15 %.

- **Emitir:** desde una orden CONFIRMADA sin factura vigente (botón «Emitir factura» en la orden).
  Copia el nombre y RTN del cliente y los libros, numera `000-001-01-00000001` y pasa la orden a FACTURADA.
  El impuesto y el total los calcula la base de datos; el descuento no puede superar el subtotal.
- **Registrar pago** (EMITIDA → PAGADA): activa una licencia de lectura por cada libro digital
  (`LIC-00000001`; si el cliente ya la tuvo, se reactiva) y marca como comprados sus favoritos y
  lista de deseados de esos libros.
- **Anular** (EMITIDA o PAGADA → ANULADA): exige motivo, revoca las licencias, cancela la orden
  y devuelve las existencias.
- **Corregir:** solo método de pago y RTN, y solo con la factura EMITIDA; los montos nunca se editan.
- **Eliminar:** borrado suave en cualquier estado; si no estaba anulada, primero se anula (devuelve
  existencias y revoca licencias).
- **Búsqueda:** número de factura, cliente, RTN o número de orden. **Filtros:** estado, método de pago y fechas de emisión.
- Reglas en `app/Services/FacturaService.php`; listado en `app/Queries/FacturaQuery.php`.
- Demostración: 10 facturas (`FacturasSeeder`): pagadas, emitidas y una anulada, con órdenes enviadas y entregadas.

### 3. Reposición de inventario (`/reposiciones`, `/api/reposiciones`)

Entradas de ejemplares físicos recibidos de un proveedor.

- **Registrar:** proveedor activo, libro físico o híbrido (los solo digitales no se reponen), cantidad,
  costo unitario, documento del proveedor y fecha de recepción (no futura). Queda en BORRADOR con
  número `REP-00000001`; el costo total lo calcula la base de datos. Un mismo documento del
  proveedor no puede registrar dos veces el mismo libro.
- **Confirmar** (BORRADOR → CONFIRMADA): suma las existencias del libro y envía un correo
  («ya está disponible») a cada cliente en **lista de deseados** de ese libro, que pasa a NOTIFICADO.
  Los correos salen después de guardar; si el servidor de correo falla, queda registrado en el log.
- **Anular:** un borrador sin efecto; una entrada confirmada resta lo que sumó, salvo que esos
  ejemplares ya se hayan vendido.
- **Editar** solo en borrador; **eliminar** (borrado suave) solo borradores o anuladas.
- **Búsqueda:** número de entrada, documento, título, ISBN o proveedor. **Filtros:** estado, proveedor y fechas de recepción.
- Reglas en `app/Services/ReposicionService.php`; correo en `app/Mail/LibroDisponibleMail.php`.
  Con `MAIL_MAILER=log` (por defecto) los correos se escriben en `storage/logs/laravel.log`.
- Demostración: 16 entradas (`ReposicionesSeeder`) y una más confirmada por `SeguimientosSeeder`. «Centroamérica en el siglo XIX» está agotado
  y tiene una entrada en borrador lista para confirmar en vivo.

### 4. Licencias de lectura (`/licencias`, `/api/licencias`)

Acceso de cada cliente a los libros digitales que compró. Una licencia por cliente y libro.

- **Nace al pagar** una factura con la línea digital del libro (`LIC-00000001`); si el cliente ya la
  tuvo (revocada o eliminada) se reactiva. **Nueva licencia** solo otorga la de una compra pagada
  que no la tiene, por ejemplo porque se eliminó.
- **Lector virtual** (`/licencias/{id}/leer`): el servidor verifica que la licencia esté ACTIVA y la
  factura PAGADA (403 si no) y registra el último acceso. El PDF se sirve desde
  `storage/app/private` por una ruta protegida (`/licencias/{id}/archivo`), nunca desde `public/`.
- **Avance:** página actual y porcentaje leído (0 a 100). La etapa (sin iniciar, en progreso,
  terminado) se calcula del porcentaje.
- **Revocar** retira el acceso; **reactivar** solo si la factura sigue pagada. Anular la factura
  revoca sus licencias. **Eliminar** (borrado suave) solo licencias revocadas.
- **Búsqueda:** código, cliente, título, ISBN o factura. **Filtros:** estado, etapa de lectura y fechas de activación.
- Reglas en `app/Services/LicenciaService.php` (la facturación también lo usa); listado en `app/Queries/LicenciaQuery.php`.
- Demostración: 21 licencias (`LicenciasSeeder`) con avances variados, dos revocadas y una eliminada
  (aparece en «Nueva licencia»). El seeder genera un PDF de muestra por libro digital
  (`app/Support/PdfMuestra.php`).

### 5. Favoritos y lista de deseados (`/seguimientos`, `/api/seguimientos`)

Libros que cada cliente guarda (favorito) o espera (lista de deseados). Una solicitud por cliente,
libro y tipo, numerada `SOL-00000001`.

- **Favorito:** cualquier libro. **Lista de deseados:** solo libros físicos agotados (422 si hay
  existencias o si es solo digital).
- **Aviso por correo:** al confirmar una reposición del libro, cada solicitud en espera PENDIENTE
  recibe «ya está disponible» y pasa a NOTIFICADO (`SeguimientoService`, usado también por la
  reposición). **Avisar ahora** lo envía a mano si el libro ya tiene existencias.
- Pagar una factura marca como COMPRADO el favorito o la espera de ese libro.
- **Editar** cambia el tipo y reinicia el aviso; **eliminar** es borrado suave, y volver a agregar
  el libro restaura la misma solicitud.
- El listado muestra los **agotados más esperados**. **Búsqueda:** solicitud, cliente, correo,
  título o ISBN. **Filtros:** tipo, estado del aviso y fechas de registro.
- Demostración: 34 solicitudes (`SeguimientosSeeder`). «Introducción a la ciberseguridad» se repuso
  y sus 3 clientes quedaron notificados; «Centroamérica en el siglo XIX» tiene 4 clientes esperando
  y su reposición en borrador: confírmela en vivo y revise los correos en `storage/logs/laravel.log`.

## Catálogos de datos maestros

Libros (`/libros`), categorías (`/categorias`), autores (`/autores`), etiquetas (`/etiquetas`),
clientes (`/clientes`) y proveedores (`/proveedores`), con crear, mostrar, actualizar, eliminar, búsqueda, filtros y paginación.
Solo para el personal. La API usa las mismas rutas bajo `/api` y la colección de Postman trae una
carpeta por catálogo.

| Método | Ruta | Respuesta |
|---|---|---|
| GET | `/api/libros?q=&categoria=&formato=&anio=&disponibilidad=&page=&per_page=` | 200 lista paginada |
| GET | `/api/categorias?q=&estado=&page=&per_page=` | 200 lista paginada |
| GET | `/api/autores?q=&estado=&nacionalidad=&page=&per_page=` | 200 lista paginada |
| GET | `/api/etiquetas?q=&page=&per_page=` | 200 lista paginada |
| GET | `/api/clientes?q=&estado=&page=&per_page=` | 200 lista paginada |
| GET | `/api/proveedores?q=&estado=&page=&per_page=` | 200 lista paginada |
| POST | `/api/{catalogo}` | 201 creado, 422 validación |
| GET | `/api/{catalogo}/{id}` | 200, 404 |
| PUT | `/api/{catalogo}/{id}` | 200, 422 validación |
| DELETE | `/api/{catalogo}/{id}` | 204, 422 si tiene operaciones a medias |

`{catalogo}` es `libros`, `categorias`, `autores`, `etiquetas`, `clientes` o `proveedores`.

Valores de los filtros: `estado` es `ACTIVO` o `INACTIVO` (en autores, `1` o `0`); `formato` es
`FISICO`, `DIGITAL` o `HIBRIDO`; `disponibilidad` es `DISPONIBLE` o `AGOTADO`; `categoria` es el id.

- Las existencias de un libro se capturan al crearlo; después cambian con órdenes y reposiciones.
- El PDF de un libro se guarda en disco privado (máximo 700 MB).
- El código de cliente (`CLI-`) lo asigna el sistema.
- **Eliminar es retirar** (borrado suave) en todos los catálogos: el registro sale de las listas, pero
  pedidos, facturas, entradas, fichas y la biblioteca del cliente lo siguen mostrando. Los libros
  digitales retirados aparecen en **Históricos** dentro de «Mi biblioteca».
- Solo lo impiden las operaciones a medias: pedidos pendientes o confirmados sin facturar (libro o
  cliente) y entradas en borrador (libro o proveedor). El ISBN de un libro retirado no se vuelve a usar.
- Cada catálogo se define en `app/Catalogos`; los controladores web y API son comunes.

## Modelo de datos

Todo el esquema se crea con migraciones (`database/migrations`) en camelCase.

| Grupo | Tablas |
|---|---|
| Catálogos de valores | `estadosRegistro`, `formatosLibro`, `modalidadesLibro`, `estadosOrden`, `estadosFactura`, `metodosPago`, `estadosReposicion`, `estadosLicencia`, `tiposSeguimiento`, `estadosNotificacion`, `secuenciasDocumento` |
| Catálogos de apoyo | `categorias`, `autores`, `libros`, `librosAutores` (N:M), `clientes`, `proveedores` |
| Módulos principales | `ordenesVenta` + `detalleOrdenesVenta`, `facturas` + `detalleFacturas`, `reposicionesInventario`, `licenciasLectura`, `seguimientosLibro` |
| Laravel | `users`, `personal_access_tokens` (Sanctum), `sessions`, `cache`, `jobs` |

- **Valores calculados:** `subtotalLinea`, `impuesto` (ISV 15 %), `total` y `costoTotal` son columnas
  generadas por la base de datos. La disponibilidad del libro y la etapa de lectura se calculan
  en los modelos, no se guardan.
- **Copias históricas:** los precios del detalle y los datos del cliente en la factura se copian
  a propósito, para conservar la información con que se vendió y facturó.
- **Restricciones:** llaves foráneas con `restrictOnDelete`, índices únicos (ISBN, códigos,
  números de documento, correo) y restricciones `CHECK` en MySQL/MariaDB (ISBN, RTN, montos y
  porcentajes).
- **Numeración correlativa:** `NumeracionService` asigna `CLI-000001`, `ORD-00000001`,
  `000-001-01-00000001`, `REP-…`, `SOL-…` y `LIC-…`, bloqueando la secuencia dentro de la transacción.
- **Fuente de verdad:** la base se crea con las migraciones y los seeders; no se necesita importar
  ningún archivo SQL.

## Base ISC305

Preparada con la skill `isc305` (Laravel 13.46, PHP 8.3, Sanctum 4).

| Elemento | Ubicación |
|---|---|
| Modelo base con SoftDeletes y auditoría (`creadoPor`, `actualizadoPor`, `eliminadoPor`) | `app/Models/ModelBase.php` |
| Login, `me` y `logout` de la API con tokens personales de 2 horas | `app/Http/Controllers/Api/AuthController.php`, `routes/api.php` |
| Login y logout web con sesión y CSRF | `app/Http/Controllers/Web/AuthController.php`, `routes/web.php` |
| Validación compartida del login | `app/Http/Requests/Auth/LoginRequest.php` |
| Vistas Blade | `resources/views/layouts/app.blade.php`, `auth/login.blade.php`, `inicio.blade.php` |
| Colección Postman v2.1 | `docs/postman/coleccion.json` |

### Seguridad

- `POST /api/login` es público y admite 6 intentos por minuto; responde 401 con un mensaje
  genérico si el correo o la contraseña no coinciden.
- `GET /api/me` y `POST /api/logout` requieren `Authorization: Bearer <token>` y admiten
  60 solicitudes por minuto. `logout` revoca solo el token usado.
- Las pantallas web exigen sesión (`auth`); `POST /login` también se limita a 6 intentos por minuto.
- Hay registro público de clientes y dos roles: `ADMIN` usa los módulos y la API; `CLIENTE` solo la
  tienda (recibe 403 en lo demás).

### Auditoría

Cada entidad de negocio extiende `ModelBase` y su migración incluye (en camelCase, a
diferencia de la convención `created_by` de la skill, para ser coherente con el modelo de datos):

```php
$table->integer('creadoPor');
$table->integer('eliminadoPor')->nullable();
$table->integer('actualizadoPor')->nullable();
$table->dateTime('fechaCreacion')->nullable();
$table->dateTime('fechaActualizacion')->nullable();
$table->softDeletes('fechaEliminacion');
```

Excepciones explícitas: los catálogos de valores (datos de referencia), la pivote simple
`librosAutores` y las líneas de detalle de órdenes y facturas (pertenecen a su documento)
no extienden `ModelBase`.

Los responsables se toman del usuario autenticado (sesión o token), nunca del formulario o JSON.
Guardan el creador y los últimos responsables, no un historial completo de cambios.

### Pruebas

```bash
php artisan test
```

Se ejecutan en SQLite en memoria (no tocan `book_db`). Cubren login válido e inválido,
validación 422, límite de intentos (API y web), `me` sin token, con token válido y vencido,
revocación en `logout`, sesión web, la auditoría de `ModelBase` (crear, editar, borrar suave
y restaurar con usuarios distintos), los seeders, las relaciones, las restricciones únicas y
los módulos de órdenes y facturación (CRUD web y API, filtros, paginación, existencias,
transiciones de estado, ISV, licencias de lectura y anulación).

### Postman

Importe `docs/postman/coleccion.json`, ajuste `base_url` (por defecto
`http://127.0.0.1:8000/api`) y ejecute **Autenticación › Iniciar sesión**, que ya trae el
usuario de demostración: el script guarda el token en la variable `token` para las demás
peticiones. **Crear orden** guarda `ordenVentaId` y **Emitir factura** guarda `facturaId` y **Crear entrada** guarda
`reposicionInventarioId` y **Otorgar licencia** guarda `licenciaLecturaId` y **Crear solicitud** guarda
`seguimientoLibroId` para
las peticiones siguientes de cada carpeta.
Cada petición tiene descripción y ejemplos de respuesta reales, incluidos los errores
(401, 403, 404, 422).

| Método | Ruta | Respuesta |
|---|---|---|
| GET | `/api/ordenes?q=&estado=&modalidad=&fecha_desde=&fecha_hasta=&page=&per_page=` | 200 lista paginada |
| POST | `/api/ordenes` | 201 creada, 422 validación |
| GET | `/api/ordenes/{id}` | 200, 404 |
| PUT | `/api/ordenes/{id}` | 200, 422 si no está pendiente |
| PATCH | `/api/ordenes/{id}/estado` | 200, 422 transición o existencias |
| DELETE | `/api/ordenes/{id}` | 204, también elimina sus facturas |
| GET | `/api/facturas?q=&estado=&metodo_pago=&fecha_desde=&fecha_hasta=&page=&per_page=` | 200 lista paginada |
| POST | `/api/facturas` | 201 emitida, 422 orden no confirmada o ya facturada |
| GET | `/api/facturas/{id}` | 200, 404 |
| PUT | `/api/facturas/{id}` | 200, 422 si no está emitida |
| POST | `/api/facturas/{id}/pagar` | 200, 422 si no está emitida |
| POST | `/api/facturas/{id}/anular` | 200, 422 sin motivo o ya anulada |
| DELETE | `/api/facturas/{id}` | 204, la anula antes si hace falta |
| GET | `/api/reposiciones?q=&estado=&proveedor=&fecha_desde=&fecha_hasta=&page=&per_page=` | 200 lista paginada |
| POST | `/api/reposiciones` | 201 borrador, 422 validación, documento repetido o libro digital |
| GET | `/api/reposiciones/{id}` | 200, 404 |
| PUT | `/api/reposiciones/{id}` | 200, 422 si no es borrador |
| POST | `/api/reposiciones/{id}/confirmar` | 200 con `clientesAvisados`, 422 si no es borrador |
| POST | `/api/reposiciones/{id}/anular` | 200, 422 ya anulada o ejemplares vendidos |
| DELETE | `/api/reposiciones/{id}` | 204, 422 si está confirmada |
| GET | `/api/licencias?q=&estado=&etapa=&fecha_desde=&fecha_hasta=&page=&per_page=` | 200 lista paginada |
| POST | `/api/licencias` | 201 otorgada, 422 factura no pagada, sin el libro o ya activa |
| GET | `/api/licencias/{id}` | 200, 404 |
| PUT | `/api/licencias/{id}` | 200 avance, 422 rango o licencia revocada |
| POST | `/api/licencias/{id}/acceso` | 200, 403 revocada o factura no pagada |
| POST | `/api/licencias/{id}/revocar` | 200, 422 ya revocada |
| POST | `/api/licencias/{id}/reactivar` | 200, 422 factura no pagada |
| DELETE | `/api/licencias/{id}` | 204, 422 si está activa |
| GET | `/api/seguimientos?q=&tipo=&estado=&fecha_desde=&fecha_hasta=&page=&per_page=` | 200 lista paginada |
| POST | `/api/seguimientos` | 201 creada, 422 repetida o espera de un libro disponible |
| GET | `/api/seguimientos/{id}` | 200, 404 |
| PUT | `/api/seguimientos/{id}` | 200 tipo cambiado, 422 reglas |
| POST | `/api/seguimientos/{id}/avisar` | 200 correo enviado, 422 libro agotado o no aplica |
| DELETE | `/api/seguimientos/{id}` | 204 |

Todas exigen `Authorization: Bearer {token}` (401 sin él) y permiten 60 solicitudes por minuto (429).
