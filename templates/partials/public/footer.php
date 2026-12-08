<?php
/** @var array $menu */
/** @var array $redes */
?>
<footer class="footer">
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand">
        <a class="logo" href="<?= url('/') ?>">AlphaLatam</a>
        <p>Periodismo de investigación y datos para la ciudadanía. Evidencia antes que consigna.</p>
      </div>

      <nav class="foot-col" aria-label="Secciones">
        <h4>Secciones</h4>
        <?php foreach (array_slice($menu, 0, 5) as $item): ?>
          <a href="<?= esc($item['url']) ?>"><?= esc($item['nombre']) ?></a>
        <?php endforeach; ?>
        <a href="<?= url('/blog') ?>">Últimas noticias</a>
      </nav>

      <nav class="foot-col" aria-label="Institucional">
        <h4>Legal</h4>
        <a href="<?= url('/legal/quienes-somos') ?>">Quiénes somos</a>
        <a href="<?= url('/legal/politica-editorial') ?>">Política editorial</a>
        <a href="<?= url('/legal/transparencia') ?>">Transparencia</a>
        <a href="<?= url('/legal/politicas-legales') ?>">Políticas legales</a>
        <a href="<?= url('/legal/politica-privacidad') ?>">Privacidad</a>
        <a href="<?= url('/denuncias') ?>">Denuncias</a>
      </nav>

      <nav class="foot-col redes" aria-label="Redes sociales">
        <h4>Redes</h4>
        <a href="<?= esc($redes['x']) ?>" <?= $redes['x'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>X / Twitter</a>
        <a href="<?= esc($redes['facebook']) ?>" <?= $redes['facebook'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>Facebook</a>
        <a href="<?= esc($redes['youtube']) ?>" <?= $redes['youtube'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>YouTube</a>
        <a href="<?= esc($redes['rss']) ?>">RSS</a>
      </nav>
    </div>

    <div class="foot-bottom">
      <span>© <span data-year><?= date('Y') ?></span> AlphaLatam · Todos los derechos reservados</span>
      <div class="social-links">
        <a href="<?= esc($redes['x']) ?>" <?= $redes['x'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>X</a>
        <a href="<?= esc($redes['facebook']) ?>" <?= $redes['facebook'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>Facebook</a>
        <a href="<?= esc($redes['youtube']) ?>" <?= $redes['youtube'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>YouTube</a>
        <a href="<?= esc($redes['rss']) ?>">RSS</a>
      </div>
    </div>
  </div>
</footer>
