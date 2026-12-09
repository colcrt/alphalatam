<?php
/**
 * Navegación lateral de páginas legales.
 * Detecta la página activa por la ruta actual.
 */
$grupos = [
    'Institucional' => [
        ['nombre' => 'Quiénes somos', 'url' => url('/legal/quienes-somos')],
        ['nombre' => 'Política editorial', 'url' => url('/legal/politica-editorial')],
        ['nombre' => 'Transparencia', 'url' => url('/legal/transparencia')],
    ],
    'Legal' => [
        ['nombre' => 'Términos y condiciones', 'url' => url('/legal/terminos-y-condiciones')],
        ['nombre' => 'Política de privacidad', 'url' => url('/legal/politica-privacidad')],
        ['nombre' => 'Política de cookies', 'url' => url('/legal/politica-cookies')],
    ],
];

$rutaActual = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$rutaActual = rtrim($rutaActual, '/');
?>
<nav class="legal-nav" aria-label="Páginas legales">
  <?php foreach ($grupos as $titulo => $paginas): ?>
    <div class="nav-group">
      <h2><?= esc($titulo) ?></h2>
      <nav>
        <?php foreach ($paginas as $pagina): ?>
          <?php $activa = str_ends_with($rutaActual, (string) parse_url($pagina['url'], PHP_URL_PATH)); ?>
          <a href="<?= esc($pagina['url']) ?>" class="<?= $activa ? 'is-active' : '' ?>"<?= $activa ? ' aria-current="page"' : '' ?>><?= esc($pagina['nombre']) ?></a>
        <?php endforeach; ?>
      </nav>
    </div>
  <?php endforeach; ?>
</nav>
