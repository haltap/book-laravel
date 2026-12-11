# B.O.O.K. — Biblioteca Online de Obras y Kiosco Digital

Sistema web de venta y facturación de libros físicos y digitales, reposición de inventario,
lectura virtual protegida y lista de espera con aviso por correo. Proyecto final de ISC-305
Programación Web (UNAH Campus Choluteca).

## Requisitos

- PHP 8.3 o superior y Composer
- MySQL 8.0.16+ o MariaDB 10.4+ (probado con MariaDB 10.11 de XAMPP en el puerto 3307)
- Node.js y npm (Tailwind CSS 4 con Vite)

## Instalación local

```bash
composer install
cp .env.example .env          # luego ajuste DB_PASSWORD si su usuario lo necesita
php artisan key:generate
php artisan migrate --seed    # crea todas las tablas y carga catálogos y datos de demostración
npm install
npm run build                 # o: npm run dev
php artisan serve
```

Para reconstruir la base desde cero (borra todos los datos de `book_db`):
`php artisan migrate:fresh --seed`.

### Credenciales de demostración

| Correo | Contraseña |
|---|---|
| `admin@book.test` | `Admin123*` |

Solo se crea fuera de producción (`UsuarioDemoSeeder`).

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
  `000-001-01-00000001`, `REP-…` y `SOL-…`, bloqueando la secuencia dentro de la transacción.
- **Referencia SQL:** `database/sql/book_db.sql` es un volcado de la base ya migrada y sembrada,
  solo para consulta. La fuente de verdad son las migraciones y seeders.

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
- No hay registro público ni roles: todo usuario autenticado comparte el mismo acceso.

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
y restaurar con usuarios distintos), los seeders, las relaciones y las restricciones únicas.

### Postman

Importe `docs/postman/coleccion.json`, ajuste `base_url` y ejecute **Iniciar sesión**:
el script guarda el token en la variable `token` para las demás peticiones.
