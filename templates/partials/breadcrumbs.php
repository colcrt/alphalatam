<?php
/**
 * Migas de pan editoriales.
 * Espera: array $breadcrumbs = [['nombre' => '...', 'url' => '...'], ...]
 */
if (empty($breadcrumbs)) {
    return;
}
?>
<nav class="crumbs" aria-label="Ruta de navegación">
  <ol>
    <li><a href="<?= url('/') ?>">Inicio</a></li>
    <?php foreach ($breadcrumbs as $i => $miga): ?>
      <li>
        <?php if (!empty($miga['url']) && $i < count($breadcrumbs) - 1): ?>
          <a href="<?= esc($miga['url']) ?>"><?= esc($miga['nombre']) ?></a>
        <?php else: ?>
          <span aria-current="page"><?= esc($miga['nombre']) ?></span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
</nav>
