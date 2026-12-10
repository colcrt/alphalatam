<?php
declare(strict_types=1);

/**
 * Artículo — Edición Alpha.
 * Espera: $post, $categoria, $autor, $comentarios, $relacionados, $breadcrumbs.
 */

$articuloUrl = url('/blog/post/' . $post->slug);
$enlaceAbsoluto = str_starts_with($articuloUrl, 'http')
    ? $articuloUrl
    : ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
        . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $articuloUrl);

$kicker = !empty($categoria->nombre)
    ? (string) $categoria->nombre
    : tipo_label($post->tipo ?? null);

$autorNombre = trim((string) ($autor->name ?? '')) ?: 'Redacción AlphaLatam';
$fecha = fecha_larga_es($post->published_at ?? '');
$fechaIso = !empty($post->published_at) ? date('c', strtotime((string) $post->published_at)) : '';
$lectura = tiempo_lectura((string) ($post->contenido ?? '')) . ' min de lectura';
$tituloCodificado = rawurlencode((string) $post->titulo);
$urlCodificada = rawurlencode($enlaceAbsoluto);

// Quill deja párrafos vacíos (<p><br></p>) al pulsar Enter dos veces: se
// eliminan para que no dupliquen la separación entre párrafos.
$contenidoHtml = (string) ($post->contenido ?? '');
do {
    $contenidoPrevio = $contenidoHtml;
    $contenidoHtml = preg_replace('~<(p|div)\b[^>]*>(?:\s|&nbsp;|<br\s*/?>)*</\1>~iu', '', $contenidoHtml) ?? $contenidoHtml;
} while ($contenidoHtml !== $contenidoPrevio);

ob_start();
?>

<article class="wrap article" itemscope itemtype="https://schema.org/NewsArticle">
  <header class="article-head">
    <a class="kicker" href="<?= $categoria ? esc(url('/categoria/' . $categoria->slug)) : esc(tipo_url($post->tipo ?? null)) ?>"><?= esc($kicker) ?></a>
    <h1 class="article-title" itemprop="headline"><?= esc($post->titulo) ?></h1>

    <?php if (!empty($post->extracto)): ?>
    <p class="article-deck" itemprop="description"><?= esc((string) $post->extracto) ?></p>
    <?php endif; ?>

    <div class="article-byline">
      <span class="avatar" aria-hidden="true"><?= esc(iniciales_autor($autorNombre)) ?></span>
      <span>
        Por <b itemprop="author"><?= esc($autorNombre) ?></b>
        <span class="sep">·</span>
        <time datetime="<?= esc($fechaIso) ?>" itemprop="datePublished"><?= esc($fecha) ?></time>
        <span class="sep">·</span>
        <?= esc($lectura) ?>
      </span>
      <div class="byline-share" aria-label="Compartir">
        <a href="https://twitter.com/intent/tweet?text=<?= $tituloCodificado ?>&amp;url=<?= $urlCodificada ?>" target="_blank" rel="noopener">X</a>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $urlCodificada ?>" target="_blank" rel="noopener">Facebook</a>
        <a href="https://api.whatsapp.com/send?text=<?= $tituloCodificado ?>%20<?= $urlCodificada ?>" target="_blank" rel="noopener">WhatsApp</a>
      </div>
    </div>
  </header>

  <figure class="article-figure">
    <?= media_box($post, '16:9', '1600 × 900 px', '', 'articulo', 'Foto principal') ?>
    <?php if (!empty($post->imagen_destacada_path) || !empty($post->media_destacada_path)): ?>
    <figcaption><?= esc((string) $post->titulo) ?> · AlphaLatam</figcaption>
    <?php endif; ?>
  </figure>

  <div class="article-layout">
    <div class="article-main">
      <?php if (!empty($post->card_embed_html) && !es_embed_video_tarjeta((string) $post->card_embed_html)): ?>
        <div class="article-embed-top"><?= embed_protegido((string) $post->card_embed_html) ?></div>
      <?php endif; ?>

      <div class="post-content" itemprop="articleBody">
        <?= embed_protegido($contenidoHtml) ?>
      </div>

      <?php if (!empty($post->fuentes)): ?>
      <section class="article-sources">
        <h2>Fuentes y documentos</h2>
        <div class="sources-body"><?= nl2br(esc((string) $post->fuentes)) ?></div>
      </section>
      <?php endif; ?>

      <div class="article-share">
        <span>Compartir</span>
        <a href="https://twitter.com/intent/tweet?text=<?= $tituloCodificado ?>&amp;url=<?= $urlCodificada ?>" target="_blank" rel="noopener">X</a>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $urlCodificada ?>" target="_blank" rel="noopener">Facebook</a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $urlCodificada ?>" target="_blank" rel="noopener">LinkedIn</a>
        <a href="https://api.whatsapp.com/send?text=<?= $tituloCodificado ?>%20<?= $urlCodificada ?>" target="_blank" rel="noopener">WhatsApp</a>
        <button class="btn-ghost copy-link" type="button" data-copy-link="<?= esc($enlaceAbsoluto) ?>">Copiar enlace</button>
      </div>

      <?php if (!empty($comentarios)): ?>
      <section class="comments" aria-labelledby="comments-title">
        <h2 id="comments-title">Comentarios (<?= count($comentarios) ?>)</h2>
        <?php foreach ($comentarios as $comentario): ?>
        <div class="comment">
          <div class="comment-head">
            <b><?= esc((string) $comentario->autor_nombre) ?></b>
            <time datetime="<?= esc((string) ($comentario->created_at ?? '')) ?>"><?= esc(fecha_corta_es($comentario->created_at ?? '')) ?></time>
          </div>
          <p><?= nl2br(esc((string) $comentario->contenido)) ?></p>
        </div>
        <?php endforeach; ?>
      </section>
      <?php endif; ?>
    </div>

    <aside class="article-side" aria-label="Contexto y servicios">
      <?php if (!empty($relacionados)): ?>
      <div class="side-block">
        <h3>Sigue leyendo</h3>
        <ol class="side-list">
          <?php foreach ($relacionados as $relacionado): ?>
          <li>
            <div>
              <h4><a href="<?= esc(url('/blog/post/' . $relacionado->slug)) ?>"><?= esc($relacionado->titulo) ?></a></h4>
              <p class="meta"><?= esc(tipo_label($relacionado->tipo ?? null)) ?> · <?= esc(fecha_corta_es($relacionado->published_at ?? '')) ?></p>
            </div>
          </li>
          <?php endforeach; ?>
        </ol>
      </div>
      <?php endif; ?>

      <div class="side-block side-newsletter">
        <span class="kicker">Boletín</span>
        <p>Recibe cada mañana una selección de investigaciones, noticias y análisis.</p>
        <form action="<?= esc(route('boletin.suscribir')) ?>" method="post" data-newsletter>
          <?= csrf_field() ?>
          <label class="skip" for="correo-lateral">Correo electrónico</label>
          <input id="correo-lateral" type="email" name="email" placeholder="tu@correo.com" autocomplete="email" required>
          <button type="submit">Suscribirme</button>
        </form>
        <p class="form-note" data-form-note>Sin spam. Baja cuando quieras.</p>
      </div>

      <?php \App\Core\View::partial('public.ad-slot', ['publicidad' => $publicidad ?? null]); ?>
    </aside>
  </div>
</article>

<?php if (!empty($relacionados)): ?>
<section class="related" aria-labelledby="related-title">
  <div class="wrap">
    <div class="sec-head">
      <div>
        <h2 id="related-title">Más de AlphaLatam</h2>
        <div class="sub">Contexto adicional para esta lectura</div>
      </div>
      <a class="more" href="<?= url('/blog') ?>">Ver todo el archivo →</a>
    </div>
    <div class="listing-grid">
      <?php foreach ($relacionados as $relacionado): ?>
      <article class="listing-card">
        <a href="<?= esc(url('/blog/post/' . $relacionado->slug)) ?>" aria-hidden="true" tabindex="-1">
          <?= media_box($relacionado, '3:2', '900 × 600') ?>
        </a>
        <span class="kicker"><?= esc(!empty($relacionado->categoria_nombre) ? (string) $relacionado->categoria_nombre : tipo_label($relacionado->tipo ?? null)) ?></span>
        <h3><a class="tlink" href="<?= esc(url('/blog/post/' . $relacionado->slug)) ?>"><?= esc($relacionado->titulo) ?></a></h3>
        <p class="meta"><?= esc(fecha_corta_es($relacionado->published_at ?? '')) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => $pageTitle ?? ((string) $post->titulo . ' — AlphaLatam'),
    'metaDescription' => $metaDescription ?? '',
    'canonical' => $canonical ?? $articuloUrl,
    'ogImage' => $ogImage ?? '',
    'ogType' => 'article',
    'jsonLd' => $jsonLd ?? [],
    'breadcrumbs' => $breadcrumbs ?? [],
]);
