<?php
declare(strict_types=1);

/**
 * Resultados de búsqueda — Edición Alpha.
 * Espera: $termino, $resultados, $total, $pageTitle.
 */

$articuloUrl = static fn(object $post): string => url('/blog/post/' . $post->slug);
$kicker = static function (object $post): string {
    if (!empty($post->categoria_nombre)) {
        return (string) $post->categoria_nombre;
    }
    return tipo_label($post->tipo ?? null);
};

ob_start();
?>

<div class="wrap page">
  <header class="page-head">
    <span class="kicker">Buscador</span>
    <h1><?= $termino !== '' ? 'Resultados para “' . esc($termino) . '”' : 'Buscar en AlphaLatam' ?></h1>
    <p class="page-deck">Encuentra investigaciones, noticias y análisis en todo el archivo del sitio.</p>

    <form class="search-form" role="search" action="<?= esc(route('buscador.index')) ?>" method="get">
      <label class="skip" for="q-buscar">Buscar</label>
      <input id="q-buscar" type="search" name="q" value="<?= esc($termino) ?>" placeholder="Palabra clave, tema o nombre" autocomplete="off" required>
      <button type="submit">Buscar</button>
    </form>

    <?php if ($termino !== ''): ?>
    <p class="result-count"><?= (int) $total ?> <?= (int) $total === 1 ? 'resultado' : 'resultados' ?><?= mb_strlen($termino) < 2 ? ' · escribe al menos 2 caracteres' : '' ?></p>
    <?php endif; ?>
  </header>

  <?php if ($termino === ''): ?>
    <div class="empty-state">
      <h2>¿Qué quieres encontrar?</h2>
      <p>Busca por tema, nombre o palabra clave. También puedes recorrer el archivo completo por secciones.</p>
      <div class="empty-links">
        <a class="btn-ghost" href="<?= url('/blog') ?>">Ver todas las publicaciones</a>
        <a class="btn-ghost" href="<?= url('/blog/investigacion') ?>">Investigaciones</a>
      </div>
    </div>
  <?php elseif ($resultados === []): ?>
    <div class="empty-state">
      <h2>Sin coincidencias</h2>
      <p>No encontramos publicaciones para “<?= esc($termino) ?>”. Prueba con una palabra más general o revisa la ortografía.</p>
      <div class="empty-links">
        <a class="btn-ghost" href="<?= url('/blog') ?>">Explorar el archivo</a>
        <a class="btn-ghost" href="<?= url('/') ?>">Volver a la portada</a>
      </div>
    </div>
  <?php else: ?>
    <div class="search-results">
      <?php foreach ($resultados as $post): ?>
      <article class="search-item">
        <a href="<?= esc($articuloUrl($post)) ?>" aria-hidden="true" tabindex="-1">
          <?= media_box($post, '3:2', '600 × 400') ?>
        </a>
        <div>
          <span class="kicker"><?= esc($kicker($post)) ?></span>
          <h2><a class="tlink" href="<?= esc($articuloUrl($post)) ?>"><?= esc($post->titulo) ?></a></h2>
          <?php if (!empty($post->extracto)): ?>
          <p class="deck"><?= esc(str_limit((string) $post->extracto, 200)) ?></p>
          <?php endif; ?>
          <p class="meta"><?= esc(trim((string) ($post->autor_nombre ?? '')) ?: 'Redacción AlphaLatam') ?> · <?= esc(fecha_corta_es($post->published_at ?? '')) ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => $pageTitle ?? 'Buscar — AlphaLatam',
    'metaDescription' => 'Busca investigaciones, noticias y análisis en el archivo de AlphaLatam.',
    'canonical' => url('/buscar') . ($termino !== '' ? '?q=' . rawurlencode($termino) : ''),
]);
