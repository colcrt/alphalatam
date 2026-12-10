<?php
/** @var array $menu */
/** @var array $redes */
?>
<footer class="footer">
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand">
        <a class="logo" href="<?= url('/') ?>">AlphaLatam</a>
        <p>Información veraz, análisis independiente y seguimiento a casos de corrupción. Datos y hechos para la ciudadanía.</p>
        <div class="social-links" aria-label="Síguenos">
          <a href="<?= esc($redes['x']) ?>" <?= $redes['x'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?> aria-label="X / Twitter">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.9 2H22l-6.8 7.8L23 22h-6.3l-4.9-6.4L6.2 22H3l7.3-8.4L1.5 2h6.4l4.4 5.9L18.9 2Zm-1.1 18h1.7L7 3.7H5.2L17.8 20Z"/></svg>
          </a>
          <a href="<?= esc($redes['facebook']) ?>" <?= $redes['facebook'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?> aria-label="Facebook">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.7c0-.9.3-1.6 1.6-1.6h1.7V4.2c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.4H7.4V14h2.7v8h3.4Z"/></svg>
          </a>
          <a href="<?= esc($redes['youtube']) ?>" <?= $redes['youtube'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?> aria-label="YouTube">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23 12s0-3.5-.4-5.2a2.7 2.7 0 0 0-1.9-1.9C19 4.5 12 4.5 12 4.5s-7 0-8.7.4a2.7 2.7 0 0 0-1.9 1.9C1 8.5 1 12 1 12s0 3.5.4 5.2a2.7 2.7 0 0 0 1.9 1.9c1.7.4 8.7.4 8.7.4s7 0 8.7-.4a2.7 2.7 0 0 0 1.9-1.9C23 15.5 23 12 23 12ZM9.8 15.3V8.7l5.7 3.3-5.7 3.3Z"/></svg>
          </a>
          <a href="<?= esc($redes['rss']) ?>" aria-label="RSS">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21a2 2 0 1 1 0-4 2 2 0 0 1 0 4Zm-2-8v3a5 5 0 0 1 5 5h3a8 8 0 0 0-8-8Zm0-7v3a12 12 0 0 1 12 12h3A15 15 0 0 0 3 6Z"/></svg>
          </a>
        </div>
      </div>

      <nav class="foot-col" aria-label="Secciones">
        <h4>Secciones</h4>
        <a href="<?= url('/noticias') ?>">Noticias</a>
        <a href="<?= url('/editorial') ?>">Editorial</a>
        <a href="<?= url('/investigacion') ?>">Investigación</a>
      </nav>

      <nav class="foot-col is-plain" aria-label="Institucional">
        <a href="<?= url('/legal/quienes-somos') ?>">Quiénes somos</a>
        <a href="<?= url('/legal/politica-editorial') ?>">Política editorial</a>
        <a href="<?= url('/legal/transparencia') ?>">Transparencia</a>
        <a href="<?= url('/denuncias') ?>">Denuncias</a>
        <a href="mailto:<?= esc(contacto_email()) ?>">Contacto</a>
      </nav>

      <nav class="foot-col" aria-label="Legal">
        <h4>Legal</h4>
        <a href="<?= url('/legal/terminos-y-condiciones') ?>">Términos y condiciones</a>
        <a href="<?= url('/legal/politica-privacidad') ?>">Política de privacidad</a>
        <a href="<?= url('/legal/politica-cookies') ?>">Política de cookies</a>
        <button type="button" class="link-button" data-cookie-settings>Configurar cookies</button>
      </nav>
    </div>

    <div class="foot-bottom">
      <span>&copy; <span data-year><?= date('Y') ?></span> AlphaLatam. Todos los derechos reservados.</span>
    </div>
  </div>
</footer>
