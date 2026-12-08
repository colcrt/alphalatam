<?php
/**
 * Paginación editorial.
 * Espera:
 *  array  $paginator
 *  string $paginaBase (opcional) ruta sin query
 */
if (($paginator['last_page'] ?? 1) <= 1) {
    return;
}

$actual = (int) ($paginator['current_page'] ?? 1);
$ultima = (int) $paginator['last_page'];
$base = $paginaBase ?? (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

$consulta = $_GET;
unset($consulta['page']);

$enlace = static function (int $pagina) use ($base, $consulta): string {
    $consulta['page'] = $pagina;
    $qs = http_build_query($consulta);
    return $base . ($qs !== '' ? '?' . $qs : '');
};

$desde = max(1, $actual - 2);
$hasta = min($ultima, $actual + 2);
?>
<nav class="pagination" aria-label="Paginación">
  <?php if ($actual > 1): ?>
    <a href="<?= esc($enlace(1)) ?>" aria-label="Primera página">«</a>
    <a href="<?= esc($enlace($actual - 1)) ?>" rel="prev">Anterior</a>
  <?php else: ?>
    <span class="is-disabled" aria-hidden="true">«</span>
  <?php endif; ?>

  <?php if ($desde > 1): ?>
    <a href="<?= esc($enlace(1)) ?>">1</a>
    <?php if ($desde > 2): ?><span class="pg-gap" aria-hidden="true">…</span><?php endif; ?>
  <?php endif; ?>

  <?php for ($i = $desde; $i <= $hasta; $i++): ?>
    <?php if ($i === $actual): ?>
      <span class="is-current" aria-current="page"><?= $i ?></span>
    <?php else: ?>
      <a href="<?= esc($enlace($i)) ?>"><?= $i ?></a>
    <?php endif; ?>
  <?php endfor; ?>

  <?php if ($hasta < $ultima): ?>
    <?php if ($hasta < $ultima - 1): ?><span class="pg-gap" aria-hidden="true">…</span><?php endif; ?>
    <a href="<?= esc($enlace($ultima)) ?>"><?= $ultima ?></a>
  <?php endif; ?>

  <?php if ($actual < $ultima): ?>
    <a href="<?= esc($enlace($actual + 1)) ?>" rel="next">Siguiente</a>
    <a href="<?= esc($enlace($ultima)) ?>" aria-label="Última página">»</a>
  <?php else: ?>
    <span class="is-disabled" aria-hidden="true">»</span>
  <?php endif; ?>
</nav>
