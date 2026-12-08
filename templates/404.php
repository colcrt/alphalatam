<?php
declare(strict_types=1);

/**
 * 404 — Edición Alpha.
 * Se carga directamente desde Response::notFound(), así que arma su propio layout.
 */

ob_start();
?>

<div class="wrap error-page">
  <span class="error-code" aria-hidden="true">404</span>
  <h1>No encontramos esta página</h1>
  <p>El enlace puede estar roto o la publicación cambió de dirección. Prueba con el archivo, la portada o el buscador.</p>

  <div class="error-actions">
    <a class="btn-primary" href="<?= url('/') ?>">Volver a la portada</a>
    <a class="btn-ghost" href="<?= url('/blog') ?>">Ver el archivo</a>
  </div>

  <form class="search-form" role="search" action="<?= esc(route('buscador.index')) ?>" method="get">
    <label class="skip" for="q-404">Buscar</label>
    <input id="q-404" type="search" name="q" placeholder="Buscar en AlphaLatam" autocomplete="off" required>
    <button type="submit">Buscar</button>
  </form>

  <div class="error-links">
    <a href="<?= url('/blog/investigacion') ?>">Investigaciones</a>
    <a href="<?= url('/blog/opinion') ?>">Opinión</a>
    <a href="<?= url('/denuncias') ?>">Denuncias</a>
    <a href="<?= url('/legal/quienes-somos') ?>">Quiénes somos</a>
  </div>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Página no encontrada — AlphaLatam',
    'metaDescription' => 'La página que buscas no existe o cambió de dirección.',
]);
