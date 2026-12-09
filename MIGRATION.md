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

- `index.php`, `.htaccess`, `assets/`, `bootstrap/`, `config/`, `migrations/`, `routes/`, `scripts/`, `src/`, `templates/`, `storage/`, `uploads/`, `robots.txt`. El sitemap se genera solo en `/sitemap.xml` (no subir uno estático).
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
- Actualizar `APP_URL` y `robots.txt` si cambia el dominio (el sitemap toma el dominio de `APP_URL` o del host de la petición).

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

- Rutas públicas: `/` (200), `/blog` (200), `/buscar` (200), `/denuncias` (200), `/login` (200), `/forgot-password` (200), `/legal/*` (200), `/sitemap` y `/sitemap.xml` (`application/xml`, 200).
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
- [x] Sincronizar el repositorio de GitHub con los cambios de producción (commit `c3374bd`).
- [ ] Rotar credenciales (panel DirectAdmin, BD; opcionalmente `APP_KEY` y reCAPTCHA).
- [ ] Tras unos días en producción, cancelar el hosting viejo.

### Archivos locales de trabajo

> El 2026-12-06 se eliminaron los artefactos temporales de la migración: `_deploy_new/`, `_old_host/`, `alphalatam-new-host.zip`, `alphalatam-deploy.zip`, los scripts `_*.php` / `_*.py` y las pruebas `_*.txt`. La única copia local del sitio es esta carpeta.

- El `.env` real de producción vive en el servidor: `/home/alphalat/domains/alphalatam.click/public_html/.env`.
- Las credenciales de la base de datos y del panel están en DirectAdmin (HostFe).
- Los backups automáticos se generan en el servidor, en `storage/backups/`.

> No subir `.env` ni archivos `.sql` a GitHub.

---

## Rediseño del front público — “Edición Alpha” (2026-12-07)

Trabajo local, sin despliegue todavía. Reemplaza el front Tailwind por el sistema visual aprobado en `template-front/`, sin tocar el panel de administración.

### Qué cambió

- **Layout público** (`templates/layouts/public.php`): cabecera navy pegajosa (fecha, logo, clima y mercados), menú de categorías pegajoso con logo compacto al hacer scroll, cinta de última hora, avisos de sesión, footer editorial y SEO/Open Graph. Se retiró el modo oscuro, Lucide y los estilos Tailwind del front; se conservan AdSense y GTM configurables por `.env` (`ADSENSE_CLIENT`, `GTM_ID`).
- **Partial nuevos**: `partials/public/{header,footer,ad-slot,poll,pagination,legal-nav}.php` y `partials/breadcrumbs.php` reescrito.
- **Portada**: `PortadaService` + `HomeController` + `templates/public/home.php` con tira de interés, destacados 60/40, últimas (1 grande + 2 apiladas + 8 tarjetas), Lo más leído + publicidad/encuesta, selección editorial de 12 tarjetas con reto 60/40, redes, investigaciones y boletín.
- **Interiores**: artículo, listado por tipo y categoría, búsqueda, denuncias, cinco páginas legales, login/registro/recuperación y 404, todos con el mismo sistema visual (`assets/css/interior.css`, incluido en `assets/css/public.css`).
- **Navegación**: `NavegacionService` usa las categorías reales de `blog_categorias` y cae a los tipos de contenido si no hay ninguna. Nueva ruta `/categoria/{slug}`.
- **RSS**: `FeedController` + ruta `/feed` (RSS 2.0, últimas 40 publicaciones).
- **Contador de lecturas**: migración `migrations/010_add_vistas_to_blog_posts.sql` (columna `vistas` + índice). `ArticuloService::registrarVista` suma una lectura por sesión y artículo; “Lo más leído” ordena por ese contador y cae a fecha si la migración no está aplicada.
- **Boletín**: `BoletinController` responde JSON cuando la petición es AJAX y conserva el POST normal con flash + redirección al referer. El formulario usa el campo `email` y CSRF.
- **Panel**: la pestaña de configuración del dashboard suma publicidad HTML, cinta de última hora, redes sociales, mercados (formato `Nombre | Valor | Variación | up/down`) y correo de contacto. Las claves se guardan en `configuraciones`. Los pares de divisas (`USD/COP`, `USD/MXN`, `USD/BRL`, `USD/CLP`…) se actualizan automáticamente vía AwesomeAPI; clima (Open-Meteo) e indicadores comparten caché de 8 horas: como máximo tres actualizaciones al día. El correo (`contacto_email`, por defecto `info@alphalatam.click`) aparece en las páginas legales y en Denuncias.
- **Helpers**: `media_box()` y `media_publica()` respetan imagen/video/GIF/embed y, si no hay media, pintan el bloque gris con proporción y medidas; se añadieron `tipo_label`, `tipo_url`, `fecha_larga_es`, `fecha_corta_es`, `tiempo_lectura`, `iniciales_autor`.
- **JS**: `assets/js/public.js` maneja menú móvil, barras pegajosas, boletín AJAX, encuesta/reto (una clave de `localStorage` por bloque), embeds permitidos, copiar enlace y fecha/año.

### Antes de desplegar

1. Ejecutar la migración `010_add_vistas_to_blog_posts.sql` en producción.
2. Revisar en el panel la publicidad, cinta, redes y mercados (si quedan vacíos se usan placeholders).
3. Definir `ADSENSE_CLIENT` y `GTM_ID` en el `.env` del servidor (o dejar vacíos para no cargar scripts).
4. Verificar `/`, `/blog`, `/categoria/<slug>`, `/blog/post/<slug>`, `/buscar?q=...`, `/feed`, `/denuncias`, `/legal/*`, `/login` y una ruta inexistente (404).
5. Las imágenes siguen saliendo de `uploads/`; los posts sin imagen muestran el bloque gris con medidas, no un hueco roto.

### Notas

- No se modificó `agentes_alphalatam` ni ningún otro sistema de `D:\Aplicaciones_opencode`.
- No se hizo ninguna petición a `alphalatam.click`.
- Sin commit ni push: los cambios quedan en el árbol de trabajo para revisión.

