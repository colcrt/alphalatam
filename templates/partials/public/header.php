<?php
/** @var array $menu */
/** @var array $masthead */
/** @var array $redes */
/** @var array $activeNav */
/** @var bool $isLoggedIn */

$clima = $masthead['clima'] ?? [];
$mercados = $masthead['mercados'] ?? [];
$ticker = $masthead['ticker'] ?? null;
$slugActivo = $activeNav['slug'] ?? '';
$tipoActivo = $activeNav['tipo'] ?? null;

// Ornamento de temporada: visible del 8 de diciembre al 6 de enero.
$diaTemporada = (int) date('md');
$temporadaNavidad = $diaTemporada >= 1208 || $diaTemporada <= 106;
?>
<a class="skip" href="#contenido">Saltar al contenido</a>

<header class="topbar">
  <div class="wrap topbar-in">
    <div class="topbar-left">
      <button class="menu-btn" type="button" id="menu-toggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobile-menu" aria-haspopup="dialog">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
      <a class="topbar-brand" href="<?= url('/') ?>" aria-label="AlphaLatam, inicio">AlphaLatam</a>
      <span class="follow-label">Síguenos</span>
      <div class="follow">
        <a href="<?= esc($redes['x']) ?>" aria-label="X (Twitter)" <?= $redes['x'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M18.9 2H22l-7.1 8.1L23.3 22h-6.5l-5.1-6.6L5.8 22H2.7l7.6-8.7L1.4 2h6.6l4.6 6.1L18.9 2Zm-1.1 18h1.8L7.3 3.8H5.4L17.8 20Z"/></svg>
        </a>
        <a href="<?= esc($redes['facebook']) ?>" aria-label="Facebook" <?= $redes['facebook'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.5 22v-8h2.7l.4-3.1h-3.1V8.9c0-.9.3-1.5 1.6-1.5h1.6V4.6c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.4H8v3.1h2.5v8h3Z"/></svg>
        </a>
        <a href="<?= esc($redes['instagram']) ?>" aria-label="Instagram" <?= $redes['instagram'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>
          <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3.2" y="3.2" width="17.6" height="17.6" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1.1" fill="currentColor" stroke="none"/></svg>
        </a>
        <a href="<?= esc($redes['youtube']) ?>" aria-label="YouTube" <?= $redes['youtube'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>
          <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="2.6" y="5.6" width="18.8" height="12.8" rx="4"/><path d="m10.4 9.4 5.2 2.6-5.2 2.6V9.4Z" fill="currentColor" stroke="none"/></svg>
        </a>
        <a href="<?= esc($redes['tiktok']) ?>" class="hide-sm" aria-label="TikTok" <?= $redes['tiktok'] !== '#' ? 'target="_blank" rel="noopener"' : '' ?>>
          <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M16.6 2c.3 1.9 1.4 3.4 3.4 3.7v3.1c-1.3.1-2.5-.3-3.5-1.1v6.7c0 3.3-2.4 5.6-5.5 5.6-3 0-5.5-2.2-5.5-5.3 0-3.2 2.6-5.5 5.9-5.3v3.2c-.3-.1-.7-.2-1-.2-1.3 0-2.3 1-2.3 2.3 0 1.4 1 2.4 2.4 2.4 1.5 0 2.5-1.1 2.5-2.7V2h3.6Z"/></svg>
        </a>
        <a href="<?= esc($redes['rss']) ?>" class="hide-sm" aria-label="RSS">
          <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M5 11a8 8 0 0 1 8 8M5 5a14 14 0 0 1 14 14"/><circle cx="5.6" cy="18.4" r="1.6" fill="currentColor" stroke="none"/></svg>
        </a>
      </div>
    </div>

    <div class="topbar-right">
      <form class="top-search" role="search" action="<?= esc(route('buscador.index')) ?>" method="get">
        <label class="skip" for="buscar">Buscar en AlphaLatam</label>
        <input id="buscar" type="search" name="q" placeholder="Buscar" autocomplete="off" value="<?= esc((string) ($_GET['q'] ?? '')) ?>">
        <button type="submit" aria-label="Buscar">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.2-3.2"/></svg>
        </button>
      </form>
      <span class="bar-div" aria-hidden="true"></span>
      <?php if ($isLoggedIn): ?>
        <a class="bar-link" href="<?= url('/admin/dashboard') ?>">Panel</a>
      <?php else: ?>
        <a class="bar-link" href="<?= url('/login') ?>">Ingresar</a>
      <?php endif; ?>
      <a class="bar-cta" href="<?= url('/#boletin') ?>">Suscribirse</a>
    </div>
  </div>
</header>

<div class="wrap masthead">
  <div class="edition">
    <span class="edition-date"><?= esc($masthead['fecha'] ?? '') ?></span>
    <span class="edition-sub">Edición Digital</span>
  </div>
  <div class="brand">
    <span class="brand-line">
      <a class="logo" href="<?= url('/') ?>" aria-label="AlphaLatam, inicio">AlphaLatam</a>
      <?php if ($temporadaNavidad): ?>
      <svg class="brand-star" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
        <path d="M12 2.4c.7 5.4 4.2 8.9 9.6 9.6-5.4.7-8.9 4.2-9.6 9.6-.7-5.4-4.2-8.9-9.6-9.6 5.4-.7 8.9-4.2 9.6-9.6Z" fill="currentColor"/>
      </svg>
      <?php endif; ?>
    </span>
    <span class="brand-tag">Periodismo de investigación</span>
  </div>
  <div class="markets" aria-label="Clima e indicadores de mercado">
    <?php if ($clima !== []): ?>
    <div class="mkt-group">
      <span class="mkt-title">Clima</span>
      <dl class="mkt-list">
        <?php foreach ($clima as $i => $ciudad): ?>
        <div>
          <dt><?= esc($ciudad['ciudad'] ?? '') ?></dt>
          <dd>
            <?php if ($i === 0): ?>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.5 19H7a4.5 4.5 0 0 1-.4-9A6 6 0 0 1 18 9.2a4.9 4.9 0 0 1-.5 9.8Z"/></svg>
            <?php endif; ?>
            <?= $ciudad['temperatura'] !== null ? (int) $ciudad['temperatura'] . ' °C' : '—' ?>
          </dd>
        </div>
        <?php endforeach; ?>
      </dl>
    </div>
    <?php endif; ?>

    <?php if ($mercados !== []): ?>
    <div class="mkt-group">
      <span class="mkt-title">Mercados</span>
      <dl class="mkt-list">
        <?php foreach ($mercados as $mercado): ?>
        <div>
          <dt><?= esc($mercado['nombre'] ?? '') ?></dt>
          <dd>
            <?= esc($mercado['valor'] ?? '') ?>
            <?php if (!empty($mercado['variacion'])): ?>
            <span class="trend <?= ($mercado['direccion'] ?? 'up') === 'down' ? 'down' : 'up' ?>"><?= esc($mercado['variacion']) ?></span>
            <?php endif; ?>
          </dd>
        </div>
        <?php endforeach; ?>
      </dl>
    </div>
    <?php endif; ?>
  </div>
</div>

<nav class="mainnav" id="mainnav" aria-label="Categorías">
  <div class="wrap nav-in">
    <a class="nav-brand" href="<?= url('/') ?>" aria-label="AlphaLatam, inicio">AlphaLatam</a>
    <?php foreach ($menu as $item): ?>
      <?php
        $activo = ($slugActivo !== '' && $slugActivo === $item['slug'])
            || ($tipoActivo !== null && $item['tipo'] !== null && $tipoActivo === $item['tipo']);
      ?>
      <a href="<?= esc($item['url']) ?>"<?= $activo ? ' class="active" aria-current="page"' : '' ?>><?= esc($item['nombre']) ?></a>
    <?php endforeach; ?>
    <a class="nav-cta" href="<?= url('/#boletin') ?>">Boletín</a>
  </div>
</nav>

<dialog class="mobile-drawer" id="mobile-menu" aria-label="Menú de navegación">
  <div class="drawer-content">
    <div class="drawer-head">
      <a class="drawer-brand" href="<?= url('/') ?>" aria-label="AlphaLatam, inicio">AlphaLatam</a>
      <button class="drawer-close" type="button" aria-label="Cerrar menú" autofocus>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
      </button>
    </div>
    <form class="drawer-search" role="search" action="<?= esc(route('buscador.index')) ?>" method="get">
      <label class="skip" for="buscar-movil">Buscar en AlphaLatam</label>
      <input id="buscar-movil" type="search" name="q" placeholder="Buscar en AlphaLatam" autocomplete="off">
      <button type="submit" aria-label="Buscar">Buscar</button>
    </form>
  </div>
</dialog>

<?php if (!empty($ticker)): ?>
<div class="ticker">
  <div class="wrap ticker-in">
    <span class="ticker-label">Última hora</span>
    <a href="<?= esc($ticker['url'] ?? url('/blog')) ?>"><?= esc($ticker['titulo'] ?? '') ?></a>
  </div>
</div>
<?php endif; ?>
