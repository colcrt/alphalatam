<?php
/**
 * Bloque publicitario de la portada y las páginas interiores.
 * Si no hay HTML configurado, muestra el marcador gris del template.
 *
 * Espera: ?string $publicidad
 */
?>
<aside class="ad-slot" aria-label="Publicidad">
  <span class="ad-label">Publicidad</span>
  <?php if (!empty($publicidad)): ?>
    <div class="ad-custom"><?= $publicidad ?></div>
  <?php else: ?>
    <div class="ad-box media ph" aria-hidden="true">
      <span class="ph-in">
        <span class="ph-size">300 × 250</span>
        <span class="ph-tag">Espacio publicitario</span>
      </span>
    </div>
  <?php endif; ?>
</aside>
