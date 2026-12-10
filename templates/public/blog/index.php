<?php
declare(strict_types=1);

/**
 * Listado de publicaciones — Edición Alpha.
 * Espera: $paginator, $tipoActual, $categoria, $menu, $pageTitle.
 */

$tipos = [
    '' => 'Todas',
    'noticia' => 'Noticias',
    'opinion' => 'Editorial',
    'investigacion' => 'Investigación',
];

$urlsTipo = [
    '' => url('/blog'),
    'noticia' => url('/noticias'),
    'opinion' => url('/editorial'),
    'investigacion' => url('/investigacion'),
];

$categorias = $categorias ?? [];

$kicker = static function (object $post): string {
    if (!empty($post->categoria_nombre)) {
        return (string) $post->categoria_nombre;
    }
    return tipo_label($post->tipo ?? null);
};

$autor = static fn(object $post): string => trim((string) ($post->autor_nombre ?? '')) ?: 'Redacción AlphaLatam';
$articuloUrl = static fn(object $post): string => url('/blog/post/' . $post->slug);
$lectura = static fn(object $post): string => tiempo_lectura((string) ($post->contenido ?? '')) . ' min';

$pagina = (int) ($paginator['current_page'] ?? 1);
$posts = $paginator['data'] ?? [];
$baseListado = $categoria
    ? url('/categoria/' . $categoria->slug)
    : ($urlsTipo[$tipoActual ?? ''] ?? url('/blog'));

// La página 2 en adelante tiene contenido propio: se canonicaliza a sí misma
// para que no se consolide con la página 1.
$canonicalListado = $pagina > 1
    ? $baseListado . '?page=' . $pagina
    : $baseListado;

$h1 = $categoria ? (string) $categoria->nombre : ($tipos[$tipoActual ?? ''] ?? 'Todas');
if (!$categoria && $tipoActual === null) {
    $h1 = 'Todas las publicaciones';
}

$deck = $categoria && !empty($categoria->descripcion)
    ? (string) $categoria->descripcion
    : 'Todas las publicaciones de AlphaLatam, ordenadas de la más reciente a la más antigua.';

if ($tipoActual === 'noticia') {
    $deck = 'Actualidad política, económica y social de la región.';
} elseif ($tipoActual === 'investigacion') {
    $deck = 'Expedientes, datos y documentos. Investigaciones abiertas para leer con tiempo.';
} elseif ($tipoActual === 'opinion') {
    $deck = 'Análisis y opinión firmados. Textos que se leen como opinión, no como noticia.';
} elseif ($tipoActual === 'redes_sociales') {
    $deck = 'Lo que publicamos y lo que circula en redes, siempre con contexto.';
}

$primero = null;
$resto = $posts;
if ($pagina === 1 && $posts !== []) {
    $primero = array_shift($resto);
}

ob_start();
?>

<div class="wrap page">
  <header class="page-head">
    <span class="kicker">Archivo</span>
    <h1><?= esc($h1) ?></h1>
    <p class="page-deck"><?= esc($deck) ?></p>
    <p class="page-meta meta"><?= (int) ($paginator['total'] ?? 0) ?> <?= (int) ($paginator['total'] ?? 0) === 1 ? 'publicación' : 'publicaciones' ?></p>

    <nav class="filterbar" aria-label="Filtrar por sección y categoría">
      <?php foreach ($tipos as $clave => $etiqueta): ?>
        <?php
          $activo = $clave === '' ? ($tipoActual === null && !$categoria) : $tipoActual === $clave;
          $destino = $urlsTipo[$clave] ?? url('/blog');
        ?>
        <a href="<?= esc($destino) ?>" class="<?= $activo ? 'is-active' : '' ?>"<?= $activo ? ' aria-current="page"' : '' ?>><?= esc($etiqueta) ?></a>
      <?php endforeach; ?>

      <?php if ($categorias !== []): ?>
        <span class="filter-sep" aria-hidden="true"></span>
        <?php foreach ($categorias as $cat): ?>
          <?php $activaCat = $categoria !== null && $categoria->slug === $cat['slug']; ?>
          <a href="<?= esc($cat['url']) ?>" class="<?= $activaCat ? 'is-active' : '' ?>"<?= $activaCat ? ' aria-current="page"' : '' ?>><?= esc($cat['nombre']) ?></a>
        <?php endforeach; ?>
      <?php endif; ?>
    </nav>
  </header>

  <?php if ($posts === []): ?>
    <div class="empty-state">
      <h2>Sin publicaciones por ahora</h2>
      <p>No encontramos artículos en esta sección. Vuelve al archivo completo o explora otra categoría.</p>
      <div class="empty-links">
        <a class="btn-ghost" href="<?= url('/blog') ?>">Ver todas las publicaciones</a>
        <a class="btn-ghost" href="<?= url('/') ?>">Ir a la portada</a>
      </div>
    </div>
  <?php else: ?>
    <div class="listing-grid">
      <?php if ($primero): ?>
      <article class="listing-card listing-lead">
        <a href="<?= esc($articuloUrl($primero)) ?>" aria-hidden="true" tabindex="-1">
          <?= media_box($primero, '16:9', '1200 × 675', '', 'card', 'Foto principal') ?>
        </a>
        <div>
          <span class="kicker"><?= esc($kicker($primero)) ?></span>
          <h2><a class="tlink" href="<?= esc($articuloUrl($primero)) ?>"><?= esc($primero->titulo) ?></a></h2>
          <?php if (!empty($primero->extracto)): ?>
          <p class="deck"><?= esc(str_limit((string) $primero->extracto, 220)) ?></p>
          <?php endif; ?>
          <p class="meta">Por <?= esc($autor($primero)) ?> · <?= esc(fecha_corta_es($primero->published_at ?? '')) ?> · <?= esc($lectura($primero)) ?> de lectura</p>
        </div>
      </article>
      <?php endif; ?>

      <?php foreach ($resto as $post): ?>
      <article class="listing-card">
        <a href="<?= esc($articuloUrl($post)) ?>" aria-hidden="true" tabindex="-1">
          <?= media_box($post, '3:2', '900 × 600') ?>
        </a>
        <span class="kicker"><?= esc($kicker($post)) ?></span>
        <h2><a class="tlink" href="<?= esc($articuloUrl($post)) ?>"><?= esc($post->titulo) ?></a></h2>
        <?php if (!empty($post->extracto)): ?>
        <p class="deck"><?= esc(str_limit((string) $post->extracto, 140)) ?></p>
        <?php endif; ?>
        <p class="meta"><?= esc(fecha_corta_es($post->published_at ?? '')) ?> · <?= esc($lectura($post)) ?> de lectura</p>
      </article>
      <?php endforeach; ?>
    </div>

    <?php \App\Core\View::partial('public.pagination', [
        'paginator' => $paginator,
        'paginaBase' => $baseListado,
    ]); ?>
  <?php endif; ?>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => $pageTitle ?? 'Publicaciones — AlphaLatam',
    'metaDescription' => $deck,
    'canonical' => $canonicalListado,
]);
