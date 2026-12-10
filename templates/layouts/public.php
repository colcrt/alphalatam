<?php

declare(strict_types=1);

use App\Core\Auth\Auth;
use App\Core\App;
use App\Services\MastheadService;
use App\Services\NavegacionService;

/**
 * Layout público — sistema "Edición Alpha".
 *
 * Espera:
 *  string $content           HTML del cuerpo
 *  string $pageTitle         <title>
 *  string $metaDescription   (opcional)
 *  string $canonical         (opcional)
 *  string $ogImage           (opcional)
 *  string $ogType            (opcional) website|article
 *  array  $jsonLd            (opcional)
 *  array  $breadcrumbs       (opcional)
 */

header('Content-Type: text/html; charset=utf-8');

try {
    $masthead = (new MastheadService())->datos();
} catch (\Throwable $e) {
    $masthead = ['fecha' => fecha_larga_es(date('Y-m-d')), 'clima' => [], 'mercados' => [], 'ticker' => null];
}

try {
    $menu = (new NavegacionService())->menu();
} catch (\Throwable $e) {
    $menu = [];
}

try {
    $redes = (new MastheadService())->redes();
} catch (\Throwable $e) {
    $redes = ['x' => '#', 'facebook' => '#', 'instagram' => '#', 'youtube' => '#', 'tiktok' => '#', 'rss' => url('/feed')];
}

$isLoggedIn = Auth::check();

$rutaPublica = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$rutaPublica = rtrim($rutaPublica, '/') ?: '/';
$activeNav = ['slug' => '', 'tipo' => null];

if (preg_match('#^/categoria/([^/]+)#', $rutaPublica, $coincidencia)) {
    $activeNav['slug'] = urldecode($coincidencia[1]);
} elseif ($rutaPublica === '/blog' && !empty($_GET['tipo']) && is_string($_GET['tipo'])) {
    $activeNav['tipo'] = $_GET['tipo'];
} elseif ($rutaPublica === '/') {
    $activeNav['slug'] = 'inicio';
}

$adsenseClient = $_ENV['ADSENSE_CLIENT'] ?? 'ca-pub-2634424902791842';
$gtmId = $_ENV['GTM_ID'] ?? 'G-T98ZBVXF57';
$consentimientoCookies = consentimiento_cookies();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<?php if ($adsenseClient): ?>
<meta name="google-adsense-account" content="<?= esc($adsenseClient) ?>">
<?php endif; ?>
<title><?= esc($pageTitle ?? 'AlphaLatam') ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('assets/css/public.css') ?>?v=20261217">

<?php require __DIR__ . '/../partials/seo-meta.php'; ?>
</head>
<body>
<?php require __DIR__ . '/../partials/public/header.php'; ?>

<?php if (!empty($breadcrumbs)): ?>
  <div class="wrap crumbs-wrap">
    <?php require __DIR__ . '/../partials/breadcrumbs.php'; ?>
  </div>
<?php endif; ?>

<?php if ($msg = flash('exito') ?: flash('success')): ?>
  <div class="wrap">
    <div class="alert alert-ok" role="alert">
      <span><?= esc($msg) ?></span>
      <button type="button" class="alert-close" aria-label="Cerrar" data-dismiss-alert>×</button>
    </div>
  </div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
  <div class="wrap">
    <div class="alert alert-error" role="alert">
      <span><?= esc($msg) ?></span>
      <button type="button" class="alert-close" aria-label="Cerrar" data-dismiss-alert>×</button>
    </div>
  </div>
<?php endif; ?>

<main id="contenido">
  <?= $content ?>
</main>

<?php require __DIR__ . '/../partials/public/footer.php'; ?>

<?php \App\Core\View::partial('public.cookie-consent', ['gtmId' => $gtmId, 'adsenseClient' => $adsenseClient]); ?>

<script src="<?= asset('assets/js/public.js') ?>?v=20261216" defer></script>

<?php if ($adsenseClient && !empty($consentimientoCookies['publicidad'])): ?>
<script data-consent-script="adsense" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?= esc($adsenseClient) ?>" crossorigin="anonymous"></script>
<?php endif; ?>
<?php if ($gtmId && !empty($consentimientoCookies['medicion'])): ?>
<script data-consent-script="ga4" async src="https://www.googletagmanager.com/gtag/js?id=<?= esc($gtmId) ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?= esc($gtmId) ?>');
</script>
<?php endif; ?>
</body>
</html>
