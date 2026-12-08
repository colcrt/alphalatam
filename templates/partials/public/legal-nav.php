<?php
/**
 * Navegación lateral de páginas legales.
 * Detecta la página activa por la ruta actual.
 */
$paginas = [
    ['nombre' => 'Quiénes somos', 'url' => url('/legal/quienes-somos')],
    ['nombre' => 'Política editorial', 'url' => url('/legal/politica-editorial')],
    ['nombre' => 'Transparencia', 'url' => url('/legal/transparencia')],
    ['nombre' => 'Políticas legales', 'url' => url('/legal/politicas-legales')],
    ['nombre' => 'Privacidad', 'url' => url('/legal/politica-privacidad')],
];

$rutaActual = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$rutaActual = rtrim($rutaActual, '/');
?>
<nav class="legal-nav" aria-label="Páginas legales">
  <h2>Institucional</h2>
  <nav>
    <?php foreach ($paginas as $pagina): ?>
      <?php $activa = str_ends_with($rutaActual, (string) parse_url($pagina['url'], PHP_URL_PATH)); ?>
      <a href="<?= esc($pagina['url']) ?>" class="<?= $activa ? 'is-active' : '' ?>"<?= $activa ? ' aria-current="page"' : '' ?>><?= esc($pagina['nombre']) ?></a>
    <?php endforeach; ?>
  </nav>
</nav>
