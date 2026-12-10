<?php
/**
 * Aviso y panel de consentimiento de cookies.
 * Espera: string $gtmId, string $adsenseClient
 */
$consentimiento = consentimiento_cookies();
?>
<div class="cookie-root"
     data-cookie-root
     data-ga-id="<?= esc($gtmId ?? '') ?>"
     data-adsense-client="<?= esc($adsenseClient ?? '') ?>">

  <section class="cookie-banner" data-cookie-banner hidden aria-label="Aviso de cookies">
    <div class="wrap cookie-banner-inner">
      <div class="cookie-banner-copy">
        <p class="cookie-banner-title">Cookies en AlphaLatam</p>
        <p>Usamos cookies necesarias para que el sitio funcione. Con tu autorización, también usamos cookies de medición y publicidad. Puedes aceptar todas, rechazar las opcionales o elegirlas por separado. Más información en la <a href="<?= esc(url('/legal/politica-cookies')) ?>">Política de cookies</a>.</p>
      </div>
      <div class="cookie-banner-actions">
        <button type="button" class="btn-ghost" data-cookie-reject>Rechazar opcionales</button>
        <button type="button" class="btn-ghost" data-cookie-configure>Configurar</button>
        <button type="button" class="btn-primary" data-cookie-accept>Aceptar todas</button>
      </div>
    </div>
  </section>

  <div class="cookie-modal" data-cookie-modal hidden>
    <div class="cookie-modal-backdrop" data-cookie-close></div>
    <div class="cookie-modal-card" role="dialog" aria-modal="true" aria-labelledby="cookie-modal-title">
      <div class="cookie-modal-head">
        <h2 id="cookie-modal-title">Configurar cookies</h2>
        <button type="button" class="cookie-close" data-cookie-close aria-label="Cerrar">&times;</button>
      </div>

      <div class="cookie-modal-body">
        <p>Las categorías necesarias siempre están activas. Las demás solo se activan si las autorizas y puedes cambiarlas cuando quieras.</p>

        <div class="cookie-cat">
          <label class="cookie-cat-row">
            <input type="checkbox" checked disabled>
            <span><strong>Necesarias</strong>Sesión, seguridad de los formularios y tu elección de cookies.</span>
          </label>
          <label class="cookie-cat-row">
            <input type="checkbox" data-cookie-cat="medicion">
            <span><strong>Medición</strong>Google Analytics. Estadísticas agregadas sobre visitas y contenidos leídos.</span>
          </label>
          <label class="cookie-cat-row">
            <input type="checkbox" data-cookie-cat="publicidad">
            <span><strong>Publicidad</strong>Google AdSense. Anuncios y medición de su rendimiento.</span>
          </label>
        </div>

        <details class="cookie-inventory">
          <summary>Inventario de cookies</summary>
          <?php \App\Core\View::partial('public.cookie-inventory'); ?>
        </details>
      </div>

      <div class="cookie-modal-actions">
        <button type="button" class="btn-ghost" data-cookie-reject>Rechazar opcionales</button>
        <button type="button" class="btn-primary" data-cookie-save>Guardar preferencias</button>
      </div>
    </div>
  </div>
</div>
