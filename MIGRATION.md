# Traslado de hosting — AlphaLatam

Guía para mover https://alphalatam.click/ de un hosting a otro.

El código ya está en GitHub, pero **GitHub NO contiene**:

- `.env` (credenciales de BD, `APP_KEY`, reCAPTCHA, etc.)
- La base de datos MySQL (artículos, usuarios, comentarios, etc.)
- La carpeta `uploads/` (imágenes de artículos, avatares, media)

Esos tres elementos deben salir del hosting antiguo.

---

## 1. Requisitos del hosting nuevo

- PHP **8.1+** con extensiones: `pdo_mysql`, `mbstring`, `gd` **con soporte WebP**, `fileinfo`, `simplexml`, `openssl`, `json`.
- MySQL **5.7+** / MariaDB **10.3+** (FULLTEXT en InnoDB).
- Apache con `mod_rewrite`, `.htaccess` permitido (`AllowOverride All`), `mod_headers`, `mod_deflate`.
- HTTPS/SSL (Let's Encrypt o el del panel).
- No requiere Node, Composer ni Laravel: el CSS ya viene compilado.

## 2. Backup del hosting antiguo (hacer YA)

En cPanel del hosting viejo:

1. **Archivos**: Administrador de archivos → seleccionar `public_html` (o la carpeta de la web) → Comprimir → descargar `.zip`. Incluye `.env` y `uploads/`.
   - Si no hay acceso a archivos, usar FTP/SFTP y descargar todo.
2. **Base de datos**: phpMyAdmin → seleccionar la BD de la web → Exportar → método **Rápido**, formato **SQL** → descargar.
   - Alternativa por SSH: `mysqldump -u USUARIO -p BASE > backup.sql`
3. Anotar del `.env` antiguo: `APP_KEY`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `RECAPTCHA_SITE_KEY`, `RECAPTCHA_SECRET_KEY`, `SESSION_DRIVER`, `CACHE_STORE`, `FILESYSTEM_DISK`.

> Guardar estos archivos fuera de GitHub (contienen secretos y datos personales).

## 3. Crear `.env` en el hosting nuevo

Copiar `.env.example` a `.env` y completar con los datos del hosting nuevo:

```
APP_NAME=AlphaLatam
APP_ENV=production
APP_KEY=<mismo APP_KEY del hosting viejo>
APP_DEBUG=false
APP_TIMEZONE=America/Bogota
APP_URL=https://alphalatam.click
APP_LOCALE=es

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=<bd_nueva>
DB_USERNAME=<usuario_nuevo>
DB_PASSWORD=<password_nuevo>

SESSION_DRIVER=file
SESSION_LIFETIME=120
CACHE_STORE=file
CACHE_PREFIX=alphalatam
FILESYSTEM_DISK=local

RECAPTCHA_SITE_KEY=<valor viejo>
RECAPTCHA_SECRET_KEY=<valor viejo>
```

## 4. Subir archivos

Subir el contenido de `alphalatam-deploy.zip` a `public_html` (o subcarpeta del dominio):

- `index.php`, `.htaccess`, `assets/`, `bootstrap/`, `config/`, `migrations/`, `routes/`, `scripts/`, `src/`, `templates/`, `storage/`, `uploads/`, `robots.txt`, `sitemap.xml` si existe.
- Crear/restaurar `.env`.
- Restaurar la carpeta `uploads/` del backup viejo.

Permisos recomendados:

```
chmod -R 755 .
chmod -R 775 storage uploads
chmod 644 .env
```

## 5. Restaurar la base de datos

En phpMyAdmin del hosting nuevo:

1. Crear la BD y el usuario (con todos los privilegios sobre esa BD).
2. Seleccionar la BD → Importar → subir el `.sql` exportado.
3. Verificar que las migraciones 007, 008 y 009 ya estén aplicadas (revisar columnas/tablas). Si el dump es de la web en producción, normalmente ya están.

Prueba rápida por SQL:

```sql
SELECT COUNT(*) FROM blog_posts;
SELECT COUNT(*) FROM users;
SHOW TABLES;
```

## 6. Dominio y DNS

- Apuntar el dominio a los nameservers del hosting nuevo, o cambiar el registro **A** a la IP nueva.
- Esperar propagación (puede tardar horas).
- Activar SSL y forzar HTTPS (el `.htaccess` ya redirige).
- Actualizar `APP_URL` y `robots.txt`/`sitemap.xml` si cambia el dominio.

## 7. Cron (backups)

Recrear la tarea en el panel (DirectAdmin → Cron Jobs) o por API, diaria. En este servidor el binario es `/usr/local/php83/bin/php`:

```
15 8 * * * /usr/local/php83/bin/php /home/alphalat/domains/alphalatam.click/public_html/scripts/cron-backup.php
```

Los backups quedan en `storage/backups/`.

## 8. Verificación post-migración

- [ ] Home carga por HTTPS.
- [ ] Un artículo abre y muestra su imagen destacada.
- [ ] Buscador devuelve resultados (FULLTEXT).
- [ ] Login en `/login` y panel `/admin/dashboard`.
- [ ] Subir una imagen en el admin (prueba GD/WebP).
- [ ] Comentarios, denuncias y suscriptores funcionan.
- [ ] `sitemap.xml` responde XML.
- [ ] No aparecen errores en `storage/logs` ni en el log del hosting.

## 9. Volver atrás (rollback)

No cancelar el hosting viejo hasta confirmar el punto 8. Si algo falla, el DNS se puede volver a apuntar al hosting anterior mientras se corrige.

---

## 10. Estado real de la migración (2026-12-06)

### Hosting nuevo (HostFe / DirectAdmin)

- IP: `148.72.177.181`
- Panel DirectAdmin: `https://148.72.177.181:2222` (cuenta `alphalat`, paquete `Web-One`)
- Dominio: `alphalatam.click`
- Docroot: `/home/alphalat/domains/alphalatam.click/public_html`
- PHP 8.3.37 (LiteSpeed), MariaDB 10.11.20, todas las extensiones requeridas (incl. `gd` con WebP y `ZipArchive`).
- BD nueva: `alphalat_blog` (usuario `alphalat_blog`). Credenciales guardadas fuera de GitHub en `_new_db_credentials.txt`.

### Completado

- [x] Descarga completa del hosting antiguo (310 archivos, 38.67 MB) y verificación.
- [x] Exportación SQL del hosting antiguo (`export-20261205-184024.sql`, 2.55 MB).
- [x] Paquete de despliegue con archivos de producción + `.env` real + `.htaccess` limpio.
- [x] Subida y extracción vía API de DirectAdmin (FTP/SFTP no funcionan en este host).
- [x] Creación de BD y usuario; importación del dump (12 tablas, 111 `blog_posts`, 4 categorías, 1 admin, 3 `configuraciones`).
- [x] Verificación de contenido: homepage 200, artículos y posts en BD, `uploads` WebP/MP4 200, CSS/JS 200, `sitemap.xml` XML, `robots.txt` 200.
- [x] Directorio raíz limpio (sin zip ni scripts de diagnóstico).

### `.htaccess` y rutas limpias (resuelto)

LiteSpeed tenía `AllowOverride None` y devolvía el 404 de LiteSpeed en rutas limpias. HostFe lo corrigió (`AllowOverride All` + `mod_rewrite`) tras el ticket **#000001794** (2026-12-05). Tras la corrección se verificó: `/login`, `/blog`, `/buscar`, `/denuncias`, `/forgot-password` y `/legal/*` responden 200; un artículo real responde 200; una ruta inexistente devuelve el 404 propio de la app; `/admin/dashboard` sin sesión responde 302 a `/login`.

### Verificaciones funcionales (2026-12-05)

Durante el bloqueo de `.htaccess` se usó un arnés temporal protegido por token (`_route_test.php`) que fija `REQUEST_URI` y ejecuta `index.php`, más dos scripts de diagnóstico (`_db_tool.php`, `_img_test.php`). Con ellos se confirmó que la aplicación funciona completa:

- Rutas públicas: `/` (200), `/blog` (200), `/buscar` (200), `/denuncias` (200), `/login` (200), `/forgot-password` (200), `/legal/*` (200), `/sitemap` (`application/xml`, 200).
- Artículo real `/blog/post/<slug>`: 200 con título, `<h1>` y contenido correctos.
- Ruta inexistente: 404 con la plantilla propia del sitio.
- `/admin/dashboard` sin sesión: 302 a `/login` (middleware correcto).
- Login real de administrador verificado (se fijó una contraseña temporal y se restauró el hash original; hash final idéntico al del dump).
- Panel admin con sesión: `/admin/dashboard`, `/admin/blog`, `/admin/categorias`, `/admin/comentarios`, `/admin/denuncias` responden 200.
- Escritura pública en BD: alta y borrado de un suscriptor de prueba en `suscriptores` (CSRF incluido).
- GD con WebP: PNG de prueba convertido a WebP 1200x675 (`image/webp`), archivo temporal eliminado.
- Escritura confirmada en `storage/`, `storage/cache`, `storage/logs`, `uploads/`, `uploads/blog`.
- Tablas reales: `activity_log`, `blog_categorias`, `blog_comentarios`, `blog_post_versiones`, `blog_posts`, `configuraciones`, `denuncias`, `etiquetables`, `etiquetas`, `redirecciones`, `suscriptores`, `users`.

Todos los scripts de diagnóstico se eliminaron del servidor, la caché de pruebas se limpió, el suscriptor de prueba se borró y el docroot quedó limpio (`.htaccess` + `index.php` presentes, sin archivos `_*.php`).

### SSL (resuelto)

Certificado Let's Encrypt wildcard `CN=*.alphalatam.click` con SANs `*.alphalatam.click` + `alphalatam.click`, emitido por DNS-01, válido **2026-12-06 → 2027-03-06**. `ssl_verify_result=0`. El dominio real responde por HTTPS sin `-k` ni `--resolve`, y `www.alphalatam.click` redirige 301 a `https://alphalatam.click/`.

### DNS (resuelto)

`alphalatam.click` resuelve a `148.72.177.181` en el autoritativo (`dns1.dnsfors.com`) y en 8.8.8.8 / 1.1.1.1 / 9.9.9.9 (TTL 3600). El hosting viejo (`185.27.134.140`) **no se cancela** hasta pasar unos días de verificación en producción, porque las bases de datos ya divergen.

### Cron de backups (resuelto)

- Job: `15 8 * * *` → `/usr/local/php83/bin/php /home/alphalat/domains/alphalatam.click/public_html/scripts/cron-backup.php`.
- Corregido `scripts/cron-backup.php`: usaba `reset()` sobre `stdClass` y fallaba; ahora usa `PDO::FETCH_COLUMN` y `SHOW CREATE TABLE ... FETCH_NUM`, y añade `SET NAMES utf8mb4`.
- Backup de prueba generado: `storage/backups/backup-2026-12-06_123708.sql`.
- Ejecución por cron confirmada con una tarea temporal (`sapi=cli`, `php=/usr/local/php83/bin/php`); sonda y job temporal eliminados.

### Pendiente

- [x] Probar `/login`, `/admin/dashboard`, `/blog`, `/buscar` y URLs de artículos con `.htaccess` activo.
- [x] Login real y subida de imagen en el admin (GD/WebP).
- [x] Comentarios, denuncias y suscriptores.
- [x] Confirmar escritura en `storage/`, `storage/cache`, `storage/logs` y `uploads/`.
- [x] Emitir SSL y comprobar redirección HTTP→HTTPS.
- [x] Cambiar DNS a `148.72.177.181` y verificar el dominio real.
- [x] Configurar cron de backups (`scripts/cron-backup.php`).
- [ ] Sincronizar el repositorio de GitHub con los cambios de producción (27 archivos difieren).
- [ ] Rotar credenciales (panel DirectAdmin, BD; opcionalmente `APP_KEY` y reCAPTCHA).
- [ ] Tras unos días en producción, cancelar el hosting viejo.

### Archivos locales relevantes

- `_deploy_new/`: árbol de producción desplegado (con `.env` real).
- `_old_host/htdocs/`: copia íntegra del hosting antiguo.
- `_old_host/db/export-20261205-184024.sql`: dump verificado.
- `alphalatam-new-host.zip`: paquete de despliegue.
- `_panel.py`: cliente reutilizable de la API de DirectAdmin.
- `_da_swagger.json`: especificación de la API del servidor.
- `_new_db_credentials.txt`: credenciales de la BD nueva.

> No subir `.env` ni archivos `.sql` a GitHub.
