# Guía de verificación en XAMPP (antes de la defensa)

Objetivo: comprobar que el sistema funciona igual con **Apache de XAMPP** que con `php artisan serve`,
sobre todo la **subida de un PDF grande** y la **apertura del lector**.

## 1. Preparar Apache y PHP (una sola vez)

1. En el panel de XAMPP inicie **Apache** y **MySQL** (el proyecto usa el puerto 3307 en `.env`).
2. Abra `C:\xampp\php\php.ini` y confirme estas líneas (sin `;` al inicio):
   - `extension=fileinfo` y `extension=mbstring` y `extension=pdo_mysql` (ya vienen activas).
   - **`extension=gd`**: en este equipo viene comentada (`;extension=gd`). Quite el `;`. Sin ella todo
     funciona, pero las portadas se sirven en tamaño original, sin miniaturas.
3. Los límites de subida (700 MB) ya van en `public/.htaccess` y no hace falta tocar `php.ini`
   mientras Apache use `mod_php` (es lo normal en XAMPP). Si prefiere `php.ini`, use:
   `upload_max_filesize=700M`, `post_max_size=720M`, `max_execution_time=600`, `max_input_time=3600`.
4. Reinicie Apache después de cambiar `php.ini`.

Comprobación rápida desde la terminal:

```powershell
C:\xampp\php\php.exe -m | findstr /i "gd fileinfo mbstring pdo_mysql"
```

## 2. Publicar el proyecto con Apache

Opción A (sencilla): copie o enlace la carpeta del proyecto y abra `http://localhost/<carpeta>/public`.
Opción B (recomendada): un host virtual que apunte a `public`:

1. En `C:\xampp\apache\conf\extra\httpd-vhosts.conf` agregue:

   ```apache
   <VirtualHost *:80>
       ServerName book.test
       DocumentRoot "C:/ruta/al/proyecto/book/public"
       <Directory "C:/ruta/al/proyecto/book/public">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

2. En `C:\Windows\System32\drivers\etc\hosts` (como administrador) agregue `127.0.0.1 book.test`.
3. En el `.env` del proyecto: `APP_URL=http://book.test`.
4. Reinicie Apache. `mod_rewrite` ya está activo en XAMPP; `AllowOverride All` es lo que permite
   que funcionen `public/.htaccess` (rutas y límites de subida).

No hace falta `php artisan storage:link`: portadas y PDF se entregan por rutas de Laravel, así que
funciona igual con Apache y con `php artisan serve`.

Después de actualizar el código ejecute, en la carpeta del proyecto:

```powershell
php artisan migrate
npm install
npm run build
php artisan portadas:miniaturas
```

## 3. Prueba de un PDF grande

1. Entre como administrador (`admin@book.test`) → **Catálogos → Libros → Agregar**.
2. Formato **Digital**; el formulario pide el PDF y oculta las existencias.
3. Suba un PDF de varios cientos de MB (puede generar uno de prueba con cualquier PDF grande).
4. Debe guardarse sin error. Si aparece «413» o «El archivo no se pudo subir», revise el paso 1.3 y reinicie Apache.
5. Compre ese libro como cliente (`cliente@book.test`) con la tarjeta de prueba `4242 4242 4242 4242`
   y ábralo desde **Biblioteca**.
6. En el lector la primera página debe verse en pocos segundos aunque el archivo sea grande
   (el lector pide el PDF por partes). En las herramientas del navegador (F12 → Red) la petición a
   `archivo/<id>` debe responder `206 Partial Content`.

## 4. Lista de comprobación del navegador

- [ ] Catálogo: combinar categoría + formato + disponibilidad + precio; aparecen los «Filtros activos» y «Limpiar filtros» vuelve al inicio.
- [ ] Paginar con filtros: los filtros se conservan en la página 2.
- [ ] Carrito desplegable: abre con el icono, cierra con `Esc` y con clic fuera; lo digital muestra «1 licencia».
- [ ] Pago: tarjeta `4000 0000 0000 0002` → rechazada y el pedido sigue pendiente; `4242 4242 4242 4242` → aprobada y va a la Biblioteca.
- [ ] Biblioteca → ficha: la guía de muestra («Guía de B.O.O.K.») lista 4 capítulos reales; cada uno abre el lector en su página.
- [ ] Lector: flechas ← →, `Esc` vuelve a la ficha, zoom y tema claro/oscuro.
- [ ] Administrador: el inicio muestra ventas por mes y libros más vendidos.
- [ ] Teclado: con `Tab` el foco siempre se ve; «Saltar al contenido» aparece al primer `Tab`.
- [ ] Inicio de sesión: al quinto intento fallido se bloquea la cuenta por unos segundos.

## 5. Laravel Boost (`CLAUDE.md`)

`CLAUDE.md` pide instalar Laravel Boost para generar guías del proyecto para asistentes de código.
**Hoy no está instalado.** Es opcional y solo para desarrollo:

```powershell
composer require laravel/boost --dev
php artisan boost:install
```

Antes de hacer commit revise qué archivos generó (`AGENTS.md`, guías y, si lo eligió, configuración MCP)
y no suba nada con rutas personales. Verifique con `composer show laravel/boost` y
`php artisan list | findstr boost`. Al desplegar use `composer install --no-dev` para que no quede en producción.

## Pruebas de la ronda de catálogos, correos y reportes

1. **Libros:** Libros → Agregar. Elija «Híbrido»: aparecen resaltados los datos de la edición impresa y el PDF. Elija una portada: se ve al instante; «Quitar imagen» la descarta. Escriba una categoría nueva y autores separados por comas: se crean al guardar. Si falla la validación, todo lo escrito se conserva.
2. **Autores:** agregue uno con país, año de nacimiento, biografía y retrato; su ficha lista sus libros. Marcarlo inactivo lo oculta del selector de libros.
3. **Proveedores:** ciudad, dirección y notas comerciales; la ficha muestra sus últimas entradas de inventario.
4. **Correos:** con `MAIL_MAILER=log` el HTML y el texto quedan en `storage/logs/laravel.log`; con Gmail, regístrese con un correo real, use «Olvidé mi contraseña» y ponga un libro físico agotado en espera y repóngalo.
5. **Reportes:** menú Reportes (solo administrador). Cambie fechas, formato y categoría; pruebe «Exportar CSV» e «Imprimir» (vista previa de impresión sin menús). Cada gráfico tiene su tabla de datos.
6. Tras `npm run build` (incluye Chart.js) no hace falta nada más; `php artisan migrate` agrega las columnas nuevas de autores y proveedores.

## Lote de tomos físicos (manga)

`php artisan db:seed --class=TomosFisicosSeeder` agrega 26 tomos de 5 sagas (Chainsaw Man, Call of the Night, The Promised Neverland, Soul Eater y Neon Genesis Evangelion) en la categoría «Manga y cómic». Es repetible. Las portadas van en `storage/app/private/portadas/<ISBN>.jpg`; luego ejecute `php artisan portadas:miniaturas`. Si falta una, el tomo muestra la portada ilustrada y puede subirla desde Libros → Editar.
