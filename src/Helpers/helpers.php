<?php

declare(strict_types=1);

function esc(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function e(?string $value): string
{
    return esc($value);
}

function str_slug(string $text): string
{
    $text = mb_strtolower(trim($text), 'UTF-8');
    $text = str_replace(
        ['á','é','í','ó','ú','ñ','ü','ä','ë','ï','ö','â','ê','î','ô','û','à','è','ì','ò','ù'],
        ['a','e','i','o','u','n','u','a','e','i','o','a','e','i','o','u','a','e','i','o','u'],
        $text
    );
    $text = preg_replace('/[^a-z0-9\-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

function str_limit(string $text, int $limit = 100, string $suffix = '...'): string
{
    if (mb_strlen($text) <= $limit) return $text;
    return mb_substr($text, 0, $limit) . $suffix;
}

function str_plural(string $word, int $count = 2): string
{
    return $count === 1 ? $word : $word . 's';
}

function date_format_es(?string $date, string $format = 'd/m/Y'): string
{
    if (!$date) return '-';
    $ts = strtotime($date);
    if (!$ts) return '-';
    return date($format, $ts);
}

function money_format_es(?float $amount): string
{
    if ($amount === null) return '-';
    return '$ ' . number_format($amount, 0, ',', '.');
}

function asset(string $path): string
{
    $url = $_ENV['APP_URL'] ?? '';
    return rtrim($url, '/') . '/' . ltrim($path, '/');
}

function url(string $path = ''): string
{
    $base = $_ENV['APP_URL'] ?? '';
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function url_raw(string $path = ''): string
{
    $base = $_ENV['APP_URL'] ?? '';
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function route(string $name, array $params = []): string
{
    $router = \App\Core\App::make(\App\Core\Router::class);
    return $router->url($name, $params);
}

function old(string $key, mixed $default = ''): mixed
{
    $directo = \App\Core\Session::get("_old_{$key}", null);
    if ($directo !== null) {
        return $directo;
    }

    static $flashOldCargado = false;
    static $flashOld = null;

    if (!$flashOldCargado) {
        $flashOld = \App\Core\Session::getFlash('old');
        $flashOldCargado = true;
    }

    if (is_array($flashOld) && array_key_exists($key, $flashOld)) {
        return $flashOld[$key];
    }

    return $default;
}

function flash(string $key): ?string
{
    return \App\Core\Session::getFlash($key);
}

function csrf_field(): string
{
    return \App\Core\Auth\Csrf::field();
}

function csrf_token(): string
{
    return \App\Core\Auth\Csrf::token();
}

function dd(mixed ...$vars): never
{
    foreach ($vars as $var) {
        echo '<pre>';
        var_dump($var);
        echo '</pre>';
    }
    exit;
}

function storage_path(string $path = ''): string
{
    $base = dirname(__DIR__, 2) . '/storage/app';
    return $path ? rtrim($base, '/') . '/' . ltrim($path, '/') : $base;
}

function json_ld(array $data): string
{
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}

function es_embed_video_tarjeta(string $embedHtml): bool
{
    foreach (['embed-youtube', 'embed-vimeo', 'embed-dailymotion', 'embed-spotify', 'embed-soundcloud'] as $clase) {
        if (str_contains($embedHtml, $clase)) {
            return true;
        }
    }
    return false;
}

/**
 * Media de la tarjeta de un artículo. Precedencia:
 *   1. Embed oEmbed de video (card_embed_html)  2. Video  3. GIF animado  4. Imagen estática.
 * Devuelve '' si no hay nada que mostrar.
 */
function tipo_label(?string $tipo): string
{
    return match ($tipo) {
        'opinion' => 'Editorial',
        'investigacion' => 'Investigación',
        'redes_sociales' => 'Redes sociales',
        'noticia' => 'Noticia',
        default => 'Contenido',
    };
}

function tipo_url(?string $tipo): string
{
    return match ($tipo) {
        'noticia' => url('/noticias'),
        'opinion' => url('/editorial'),
        'investigacion' => url('/investigacion'),
        'redes_sociales' => url('/blog?tipo=redes_sociales'),
        default => url('/blog'),
    };
}

function fecha_larga_es(?string $date): string
{
    if (!$date) return '';
    $ts = strtotime($date);
    if (!$ts) return '';

    $dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
    $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

    $texto = $dias[(int) date('w', $ts)] . ', ' . (int) date('j', $ts) . ' de ' . $meses[(int) date('n', $ts) - 1] . ' de ' . date('Y', $ts);
    return mb_strtoupper(mb_substr($texto, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($texto, 1, null, 'UTF-8');
}

function fecha_corta_es(?string $date): string
{
    if (!$date) return '';
    $ts = strtotime($date);
    if (!$ts) return '';
    $meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    return (int) date('j', $ts) . ' ' . $meses[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
}

function tiempo_lectura(string $html): int
{
    $texto = trim(preg_replace('/\s+/u', ' ', strip_tags($html)) ?? '');
    if ($texto === '') return 1;
    $palabras = preg_split('/\s+/u', $texto) ?: [];
    return max(1, (int) ceil(count($palabras) / 200));
}

function iniciales_autor(?string $nombre): string
{
    $nombre = trim((string) $nombre);
    if ($nombre === '') return 'AL';

    $partes = preg_split('/\s+/u', $nombre) ?: [];
    $iniciales = '';
    foreach ($partes as $parte) {
        if ($parte === '') continue;
        $iniciales .= mb_substr($parte, 0, 1, 'UTF-8');
        if (mb_strlen($iniciales, 'UTF-8') >= 2) break;
    }

    return mb_strtoupper($iniciales ?: 'AL', 'UTF-8');
}

/**
 * Correo público de contacto. Se define en el panel (clave `contacto_email`);
 * si no hay valor válido se usa info@alphalatam.click.
 */
function contacto_email(): string
{
    static $email = null;
    if ($email !== null) {
        return $email;
    }

    $valor = '';
    try {
        $valor = (string) (\App\Core\App::make(\App\Services\ConfiguracionService::class)
            ->obtener('contacto_email', '') ?? '');
    } catch (\Throwable $e) {
        $valor = '';
    }

    $valor = trim($valor);
    $email = $valor !== '' && filter_var($valor, FILTER_VALIDATE_EMAIL) !== false
        ? $valor
        : 'info@alphalatam.click';

    return $email;
}

/**
 * Estado del consentimiento de cookies guardado en la cookie `al_consent`.
 * Formato: v1.m{0|1}.a{0|1}.t{unix}. Sin cookie válida no hay autorización.
 *
 * @return array{existe:bool,medicion:bool,publicidad:bool,fecha:int}
 */
function consentimiento_cookies(): array
{
    $raw = (string) ($_COOKIE['al_consent'] ?? '');

    if (preg_match('/^v1\.m([01])\.a([01])\.t(\d{1,12})$/', $raw, $m)) {
        return [
            'existe' => true,
            'medicion' => $m[1] === '1',
            'publicidad' => $m[2] === '1',
            'fecha' => (int) $m[3],
        ];
    }

    return ['existe' => false, 'medicion' => false, 'publicidad' => false, 'fecha' => 0];
}

/**
 * Nombre legible del proveedor de un embed a partir de su URL.
 */
function proveedor_embed(string $url): string
{
    $host = strtolower((string) (parse_url($url, PHP_URL_HOST) ?: ''));
    $proveedores = [
        'youtube.com' => 'YouTube',
        'youtube-nocookie.com' => 'YouTube',
        'youtu.be' => 'YouTube',
        'vimeo.com' => 'Vimeo',
        'spotify.com' => 'Spotify',
        'soundcloud.com' => 'SoundCloud',
        'twitter.com' => 'X',
        'x.com' => 'X',
        'tiktok.com' => 'TikTok',
        'instagram.com' => 'Instagram',
        'facebook.com' => 'Facebook',
        'reddit.com' => 'Reddit',
        'twitch.tv' => 'Twitch',
        'giphy.com' => 'Giphy',
        'dailymotion.com' => 'Dailymotion',
        'codepen.io' => 'CodePen',
    ];

    foreach ($proveedores as $dominio => $nombre) {
        if ($host === $dominio || str_ends_with($host, '.' . $dominio)) {
            return $nombre;
        }
    }

    return 'el sitio externo';
}

/**
 * Sustituye cada iframe externo por una puerta que solo lo carga tras un clic.
 * Así la página no contacta al proveedor antes de la decisión del lector.
 */
function embed_protegido(string $html): string
{
    if ($html === '' || stripos($html, '<iframe') === false) {
        return $html;
    }

    $resultado = preg_replace_callback(
        '/<iframe\b[^>]*>(?:\s*<\/iframe>)?/i',
        static function (array $coincidencia): string {
            $etiqueta = $coincidencia[0];

            if (!preg_match('/\bsrc\s*=\s*(["\'])(.*?)\1/iu', $etiqueta, $src)) {
                return $etiqueta;
            }

            $url = html_entity_decode($src[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $host = strtolower((string) (parse_url($url, PHP_URL_HOST) ?: ''));
            $hostActual = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
            $hostActual = preg_replace('/:\d+$/', '', $hostActual) ?? $hostActual;

            if ($host === '' || $host === $hostActual) {
                return $etiqueta;
            }

            $proveedor = proveedor_embed($url);

            return '<div class="embed-gate" data-embed-gate>'
                . '<span class="embed-gate-kicker">Contenido externo</span>'
                . '<p class="embed-gate-title">' . esc($proveedor) . '</p>'
                . '<p class="embed-gate-text">Al cargarlo, ' . esc($proveedor) . ' puede usar cookies y recibir datos de tu navegador.</p>'
                . '<button type="button" class="embed-gate-btn" data-embed-load="' . esc(rawurlencode($etiqueta)) . '">Cargar contenido</button>'
                . '</div>';
        },
        $html
    );

    return $resultado ?? $html;
}

/**
 * Placeholder sin botón para tarjetas enlazadas: evita cargar el iframe
 * dentro de un enlace y remite al artículo, donde está la puerta de carga.
 */
function embed_placeholder(string $html): string
{
    if ($html === '' || stripos($html, '<iframe') === false) {
        return $html;
    }

    preg_match('/\bsrc\s*=\s*(["\'])(.*?)\1/iu', $html, $src);
    $url = isset($src[2]) ? html_entity_decode($src[2], ENT_QUOTES | ENT_HTML5, 'UTF-8') : '';
    $proveedor = $url !== '' ? proveedor_embed($url) : 'Contenido externo';

    return '<span class="embed-ph"><span class="embed-ph-kicker">Contenido externo</span>'
        . '<span class="embed-ph-title">' . esc($proveedor) . '</span></span>';
}

/**
 * Media pública con respaldo editorial: si el post no tiene imagen,
 * video, GIF o embed, devuelve el bloque gris con proporción y medidas.
 */
function media_publica(array|object $post, string $ratio = '3/2', string $medidas = '1200 × 800', string $contexto = 'card', string $etiqueta = ''): string
{
    $obtener = static fn(string $campo): string => (string) (is_object($post) ? ($post->$campo ?? '') : ($post[$campo] ?? ''));

    $titulo = esc($obtener('titulo'));
    $imagen = $obtener('imagen_destacada_path');
    $mediaPath = $obtener('media_destacada_path');
    $mediaTipo = $obtener('media_destacada_tipo');
    $embedHtml = $obtener('card_embed_html');

    if ($embedHtml !== '' && es_embed_video_tarjeta($embedHtml)) {
        if ($contexto === 'articulo') {
            return '<div class="media-embed">' . embed_protegido($embedHtml) . '</div>';
        }

        return '<div class="media-embed">' . embed_placeholder($embedHtml) . '</div>';
    }

    if ($mediaPath !== '' && $mediaTipo === 'video') {
        $poster = $imagen !== '' ? ' poster="' . esc(asset('uploads/' . $imagen)) . '"' : '';
        $atributos = $contexto === 'articulo'
            ? ' controls preload="metadata"'
            : ' autoplay muted loop playsinline preload="metadata"';
        return '<video' . $atributos . $poster . ' class="media-img"><source src="' . esc(asset('uploads/' . $mediaPath)) . '"></video>';
    }

    if ($mediaPath !== '' && $mediaTipo === 'gif') {
        return '<img src="' . esc(asset('uploads/' . $mediaPath)) . '" alt="' . $titulo . '" loading="lazy" decoding="async" class="media-img">';
    }

    if ($imagen !== '') {
        return '<img src="' . esc(asset('uploads/' . $imagen)) . '" alt="' . $titulo . '" loading="lazy" decoding="async" class="media-img">';
    }

    $leyenda = '<span class="ph-in"><span class="ph-size">' . esc($ratio) . ' · ' . esc($medidas) . '</span>'
        . ($etiqueta !== '' ? '<span class="ph-tag">' . esc($etiqueta) . '</span>' : '')
        . '</span>';

    return $leyenda;
}

/**
 * Envuelve la media pública en su contenedor `.media`, añadiendo `.ph`
 * únicamente cuando el post no tiene imagen, video, GIF o embed.
 */
function media_box(array|object $post, string $ratio = '3/2', string $medidas = '1200 × 800', string $extra = '', string $contexto = 'card', string $etiqueta = ''): string
{
    $html = media_publica($post, $ratio, $medidas, $contexto, $etiqueta);
    $clasePh = str_contains($html, 'ph-in') ? ' ph' : '';
    $extra = trim($extra);

    return '<div class="media' . $clasePh . ($extra !== '' ? ' ' . $extra : '') . '">' . $html . '</div>';
}

function render_card_media(array|object $post, string $contenedorClases = '', string $mediaClases = 'w-full h-full object-cover'): string
{
    $obtener = static fn(string $campo): string => (string) (is_object($post) ? ($post->$campo ?? '') : ($post[$campo] ?? ''));

    $titulo = esc($obtener('titulo'));
    $imagen = $obtener('imagen_destacada_path');
    $mediaPath = $obtener('media_destacada_path');
    $mediaTipo = $obtener('media_destacada_tipo');
    $embedHtml = $obtener('card_embed_html');

    if ($embedHtml !== '' && es_embed_video_tarjeta($embedHtml)) {
        $clasesContenedor = $contenedorClases !== '' ? $contenedorClases : $mediaClases;
        if (!str_contains($clasesContenedor, 'overflow')) {
            $clasesContenedor .= ' overflow-hidden';
        }
        return '<div class="media-card ' . esc($clasesContenedor) . '">' . embed_placeholder($embedHtml) . '</div>';
    }

    if ($mediaPath !== '' && $mediaTipo === 'video') {
        $poster = $imagen !== '' ? ' poster="' . esc(asset('uploads/' . $imagen)) . '"' : '';
        return '<video autoplay muted loop playsinline preload="auto"' . $poster . ' class="' . esc($mediaClases) . '"><source src="' . esc(asset('uploads/' . $mediaPath)) . '"></video>';
    }

    if ($mediaPath !== '' && $mediaTipo === 'gif') {
        return '<img src="' . esc(asset('uploads/' . $mediaPath)) . '" alt="' . $titulo . '" loading="lazy" decoding="async" class="' . esc($mediaClases) . '">';
    }

    if ($imagen !== '') {
        return '<img src="' . esc(asset('uploads/' . $imagen)) . '" alt="' . $titulo . '" loading="lazy" decoding="async" class="' . esc($mediaClases) . '">';
    }

    return '';
}
