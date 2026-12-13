# Publicar B.O.O.K. en AWS (Lightsail o EC2)

Una sola instancia con Ubuntu, Nginx, PHP 8.3 y MariaDB. Tiempo aproximado: 1 hora.
Los bloques `powershell` se ejecutan en **su computadora**; los bloques `bash`, en **el servidor**.

Sustituya `SU_IP` por la IP del servidor y `SU_DOMINIO` por su dominio (por ejemplo `mibook.duckdns.org`).

---

## 1. Crear la instancia

**Lightsail (recomendada):** Create instance → Linux/Unix → *OS only* → **Ubuntu 24.04 LTS** →
plan de 2 GB → Create. Luego, en **Networking**:

1. Cree una **IP estática** y asóciela a la instancia.
2. En el firewall deje solo **22 (SSH), 80 (HTTP) y 443 (HTTPS)**. No abra el 3306.

**EC2:** Launch instance → Ubuntu 24.04 → `t3.small` → cree un par de claves → *Security group*
con los puertos 22 (solo su IP), 80 y 443 → 20 GB de disco → asocie una *Elastic IP*.

Descargue la clave `.pem` y guárdela fuera del proyecto.

> **Costo:** revise el precio vigente y cree una alerta en *AWS Budgets*. Una instancia detenida
> puede seguir cobrando; al terminar el curso, **elimine** la instancia y la IP estática.

## 2. Dominio

En [duckdns.org](https://www.duckdns.org) cree un subdominio gratuito y apúntelo a `SU_IP`.

## 3. Preparar sus archivos

La base, las portadas, las fotos y los PDF **no están en git**. En la carpeta `book`, con MariaDB encendido:

```powershell
New-Item -ItemType Directory -Force "$HOME\book-despliegue"
```

```powershell
npm run build
```

```powershell
& "C:\Program Files\MariaDB 12.0\bin\mariadb-dump.exe" -h 127.0.0.1 -P 3307 -u root --result-file="$HOME\book-despliegue\base.sql" book_db
```

Si su usuario de MariaDB tiene contraseña, agregue `-p` antes de `--result-file` y escríbala cuando la pida.

```powershell
tar -czf "$HOME\book-despliegue\archivos.tar.gz" -C storage\app\private autores fotos libros portadas
```

```powershell
tar -czf "$HOME\book-despliegue\build.tar.gz" -C public build
```

```powershell
scp -i "RUTA\clave.pem" "$HOME\book-despliegue\base.sql" "$HOME\book-despliegue\archivos.tar.gz" "$HOME\book-despliegue\build.tar.gz" ubuntu@SU_IP:~
```

## 4. Instalar el software en el servidor

```powershell
ssh -i "RUTA\clave.pem" ubuntu@SU_IP
```

```bash
sudo apt update && sudo apt upgrade -y
```

```bash
sudo apt install -y nginx mariadb-server composer git unzip php8.3-fpm php8.3-cli php8.3-mysql php8.3-mbstring php8.3-xml php8.3-curl php8.3-zip php8.3-gd php8.3-intl php8.3-bcmath
```

Con 1 GB de memoria o menos, agregue intercambio:

```bash
sudo fallocate -l 1G /swapfile && sudo chmod 600 /swapfile && sudo mkswap /swapfile && sudo swapon /swapfile && echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
```

## 5. Base de datos

Windows no distingue mayúsculas en los nombres de tabla y Linux sí. Sin este ajuste el sitio
da error 500 (`Table 'book_db.formatosLibro' doesn't exist`):

```bash
printf '[mariadb]\nlower_case_table_names=1\n' | sudo tee /etc/mysql/mariadb.conf.d/99-book.cnf
sudo systemctl restart mariadb
```

```bash
sudo mariadb
```

Escriba dentro de MariaDB, con una contraseña **nueva y larga**:

```sql
CREATE DATABASE book_db CHARACTER SET utf8mb4;
CREATE USER 'book'@'localhost' IDENTIFIED BY 'CLAVE_DE_LA_BASE';
GRANT ALL PRIVILEGES ON book_db.* TO 'book'@'localhost';
EXIT;
```

```bash
sudo mariadb book_db < ~/base.sql
```

## 6. El proyecto

```bash
sudo mkdir -p /var/www/book && sudo chown ubuntu:www-data /var/www/book
git clone https://github.com/haltap/book-laravel.git /var/www/book
cd /var/www/book
composer install --no-dev --optimize-autoloader
tar -xzf ~/build.tar.gz -C public
mkdir -p storage/app/private && tar -xzf ~/archivos.tar.gz -C storage/app/private
cp .env.example .env && php artisan key:generate
nano .env
```

Cambie estas líneas del `.env` (guarde con `Ctrl+O`, salga con `Ctrl+X`):

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://SU_DOMINIO
LOG_LEVEL=warning
DB_PORT=3306
DB_USERNAME=book
DB_PASSWORD="CLAVE_DE_LA_BASE"
SESSION_SECURE_COOKIE=true
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=su_cuenta@gmail.com
MAIL_PASSWORD="su contraseña de aplicación"
MAIL_FROM_ADDRESS="su_cuenta@gmail.com"
```

Permisos y caché:

```bash
sudo chown -R ubuntu:www-data /var/www/book
sudo chmod -R 775 storage bootstrap/cache
chmod 640 .env
git config core.filemode false
sudo find storage bootstrap/cache -type d -exec chmod g+s {} +
php artisan optimize
```

## 7. Cambiar las contraseñas de demostración

Las del `README.md` son **públicas**. Hágalo antes de abrir el sitio:

```bash
php artisan tinker
```

Una línea por cuenta, con claves distintas y nuevas:

```php
App\Models\User::where('email', 'admin@book.test')->firstOrFail()->forceFill(['password' => 'CLAVE_NUEVA_ADMIN'])->save();
App\Models\User::where('email', 'cliente@book.test')->firstOrFail()->forceFill(['password' => 'CLAVE_NUEVA_CLIENTE'])->save();
exit
```

## 8. PHP y Nginx

Límite de subida para portadas y libros PDF:

```bash
printf 'upload_max_filesize=100M\npost_max_size=105M\n' | sudo tee /etc/php/8.3/fpm/conf.d/99-book.ini
```

```bash
sudo nano /etc/nginx/sites-available/book
```

```nginx
server {
    listen 80;
    server_name SU_DOMINIO;
    root /var/www/book/public;
    index index.php;
    client_max_body_size 105M;

    location / { try_files $uri $uri/ /index.php?$query_string; }

    location ~ ^/index\.php(/|$) {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ \.php$ { return 404; }
    location ~ /\.(?!well-known) { deny all; }

    location ~* \.mjs$ { types { } default_type application/javascript; }
}
```

```bash
sudo ln -s /etc/nginx/sites-available/book /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl restart php8.3-fpm nginx
```

## 9. HTTPS

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d SU_DOMINIO
```

Acepte la redirección a HTTPS. El certificado se renueva solo.

## 10. Comprobar

- [ ] `https://SU_DOMINIO` muestra el catálogo con sus portadas.
- [ ] `https://SU_DOMINIO/up` responde.
- [ ] El administrador entra con la clave **nueva** y la de demostración ya no sirve.
- [ ] Un registro nuevo recibe el correo y el botón abre el sitio desde el teléfono.
- [ ] El lector abre un libro digital.
- [ ] Se puede subir un libro con portada.
- [ ] Una dirección inventada muestra la página 404, sin detalles técnicos.

Al terminar, borre las copias que subió:

```bash
rm ~/base.sql ~/archivos.tar.gz ~/build.tar.gz
```

---

## Actualizar después de un cambio

En su computadora haga `git push`. Si cambió estilos o JavaScript, repita `npm run build`,
el `tar` de `build` y el `scp`, y en el servidor ejecute primero
`tar -xzf ~/build.tar.gz -C /var/www/book/public`. Después:

```bash
cd /var/www/book && php artisan down && git pull && composer install --no-dev --optimize-autoloader && php artisan migrate --force && php artisan optimize && php artisan up
```

## Respaldo

```bash
sudo mariadb-dump book_db > ~/respaldo-$(date +%F).sql
```

## Si algo falla

| Síntoma | Revise |
|---|---|
| Error 500 | `tail -50 /var/www/book/storage/logs/laravel.log` |
| Error 502 | `sudo systemctl status php8.3-fpm` |
| Sin estilos | Que exista `public/build/manifest.json` |
| No llegan correos | La contraseña de aplicación y el registro anterior |
| Cambió el `.env` y no se nota | `php artisan optimize` |
| No deja subir un archivo | Los límites del paso 8 |
