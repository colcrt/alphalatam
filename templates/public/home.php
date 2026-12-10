<?php
declare(strict_types=1);

/**
 * Portada — Edición Alpha.
 * Espera: $destacados, $ultimas, $masLeidas, $editorial, $redes, $redesUrl,
 *         $investigacion, $interes, $encuesta, $reto, $publicidad.
 */

$kicker = static function (?object $post): string {
    if (!empty($post->categoria_nombre)) {
        return (string) $post->categoria_nombre;
    }
    return tipo_label($post->tipo ?? null);
};

$autor = static function (?object $post): string {
    return trim((string) ($post->autor_nombre ?? '')) ?: 'Redacción AlphaLatam';
};

$articuloUrl = static fn(object $post): string => url('/blog/post/' . $post->slug);
$lectura = static fn(object $post): string => tiempo_lectura((string) ($post->contenido ?? '')) . ' min de lectura';
$fecha = static fn(object $post): string => fecha_corta_es($post->published_at ?? '');

$destacadoPrincipal = $destacados[0] ?? null;
$destacadoSecundario = $destacados[1] ?? null;

$ultimaPrincipal = $ultimas[0] ?? null;
$ultimasApiladas = array_slice($ultimas, 1, 2);
$ultimasTarjetas = array_slice($ultimas, 3, 8);

$edPrincipal = $editorial[0] ?? null;
$edMinis = array_slice($editorial, 1, 2);
$edTarjetas = array_slice($editorial, 3, 3);
$edBreves = array_slice($editorial, 6, 6);

ob_start();
?>

<?php if ($interes !== []): ?>
<section class="wrap interest" aria-label="Artículos de interés">
  <div class="interest-grid">
    <?php foreach ($interes as $post): ?>
    <a class="int-item" href="<?= esc($articuloUrl($post)) ?>">
      <?= media_box($post, '89/55', '89 × 55', 'int-thumb') ?>
      <span class="int-title"><?= esc($post->titulo) ?></span>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="wrap hero" aria-labelledby="destacadas-title">
  <div class="hero-grid">
    <?php if ($destacadoPrincipal): ?>
    <article class="hero-card hero-main">
      <div class="hero-head">
        <span class="kicker"><?= esc($kicker($destacadoPrincipal)) ?></span>
        <h1 id="destacadas-title">
          <a class="tlink" href="<?= esc($articuloUrl($destacadoPrincipal)) ?>"><?= esc($destacadoPrincipal->titulo) ?></a>
        </h1>
      </div>
      <a href="<?= esc($articuloUrl($destacadoPrincipal)) ?>" aria-hidden="true" tabindex="-1">
        <?= media_box($destacadoPrincipal, '16:9', '1600 × 900 px', '', 'articulo', 'Foto principal') ?>
      </a>
      <?php if (!empty($destacadoPrincipal->extracto)): ?>
      <p class="deck"><?= esc((string) $destacadoPrincipal->extracto) ?></p>
      <?php endif; ?>
      <div class="byline">
        <span class="avatar" aria-hidden="true"><?= esc(iniciales_autor($autor($destacadoPrincipal))) ?></span>
        <span>
          <b><?= esc($autor($destacadoPrincipal)) ?></b>
          <span class="sep">·</span> <?= esc($fecha($destacadoPrincipal)) ?>
          <span class="sep">·</span> <?= esc($lectura($destacadoPrincipal)) ?>
        </span>
      </div>
    </article>
    <?php endif; ?>

    <?php if ($destacadoSecundario): ?>
    <article class="hero-card hero-second">
      <div class="hero-head">
        <span class="kicker"><?= esc($kicker($destacadoSecundario)) ?></span>
        <h2>
          <a class="tlink" href="<?= esc($articuloUrl($destacadoSecundario)) ?>"><?= esc($destacadoSecundario->titulo) ?></a>
        </h2>
      </div>
      <a href="<?= esc($articuloUrl($destacadoSecundario)) ?>" aria-hidden="true" tabindex="-1">
        <?= media_box($destacadoSecundario, '4:3', '800 × 600 px', '', 'articulo', 'Foto secundaria') ?>
      </a>
      <?php if (!empty($destacadoSecundario->extracto)): ?>
      <p class="deck"><?= esc((string) $destacadoSecundario->extracto) ?></p>
      <?php endif; ?>
      <p class="meta"><?= esc($fecha($destacadoSecundario)) ?> <span class="sep">·</span> <?= esc($lectura($destacadoSecundario)) ?></p>
    </article>
    <?php endif; ?>
  </div>
</section>

<?php if ($ultimaPrincipal): ?>
<section class="wrap latest" id="ultimas" aria-labelledby="ultimas-title">
  <div class="sec-head">
    <div>
      <h2 id="ultimas-title">Últimas noticias</h2>
      <div class="sub">Actualidad política, económica y social de la región</div>
    </div>
    <a class="more" href="<?= url('/blog/noticia') ?>">Ver todas →</a>
  </div>

  <div class="latest-top">
    <article class="latest-feature">
      <a href="<?= esc($articuloUrl($ultimaPrincipal)) ?>" aria-hidden="true" tabindex="-1">
        <?= media_box($ultimaPrincipal, '3:4', '900 × 1200', '', 'articulo') ?>
      </a>
      <div>
        <span class="kicker"><?= esc($kicker($ultimaPrincipal)) ?></span>
        <h3><a class="tlink" href="<?= esc($articuloUrl($ultimaPrincipal)) ?>"><?= esc($ultimaPrincipal->titulo) ?></a></h3>
        <?php if (!empty($ultimaPrincipal->extracto)): ?>
        <p class="deck"><?= esc((string) $ultimaPrincipal->extracto) ?></p>
        <?php endif; ?>
        <p class="meta"><?= esc($fecha($ultimaPrincipal)) ?> · <?= esc($lectura($ultimaPrincipal)) ?></p>
      </div>
    </article>

    <?php if ($ultimasApiladas !== []): ?>
    <div class="latest-stack">
      <?php foreach ($ultimasApiladas as $post): ?>
      <article class="latest-mini">
        <a href="<?= esc($articuloUrl($post)) ?>" aria-hidden="true" tabindex="-1">
          <?= media_box($post, '3:2', '600 × 400') ?>
        </a>
        <div>
          <span class="kicker"><?= esc($kicker($post)) ?></span>
          <h3><a class="tlink" href="<?= esc($articuloUrl($post)) ?>"><?= esc($post->titulo) ?></a></h3>
          <p class="meta"><?= esc($fecha($post)) ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <?php if ($ultimasTarjetas !== []): ?>
  <div class="latest-cards">
    <?php foreach ($ultimasTarjetas as $post): ?>
    <article class="latest-card">
      <a href="<?= esc($articuloUrl($post)) ?>" aria-hidden="true" tabindex="-1">
        <?= media_box($post, '16:9', '1200 × 675') ?>
      </a>
      <span class="kicker"><?= esc($kicker($post)) ?></span>
      <h3><a class="tlink" href="<?= esc($articuloUrl($post)) ?>"><?= esc($post->titulo) ?></a></h3>
      <?php if (!empty($post->extracto)): ?>
      <p class="deck"><?= esc(str_limit((string) $post->extracto, 150)) ?></p>
      <?php endif; ?>
      <p class="meta"><?= esc($fecha($post)) ?></p>
    </article>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="mostread-row">
    <div class="mostread-col" id="lo-mas-leido" aria-labelledby="mostread-title">
      <div class="sec-head">
        <div>
          <h2 id="mostread-title">Lo más leído</h2>
          <div class="sub">Los artículos más leídos</div>
        </div>
        <a class="more" href="<?= url('/blog') ?>">Ver todas →</a>
      </div>

      <?php if ($masLeidas !== []): ?>
      <ol class="mostread-list">
        <?php foreach ($masLeidas as $post): ?>
        <li>
          <a class="media mread-thumb<?= str_contains(media_publica($post, '3:2', '600 × 400'), 'ph-in') ? ' ph' : '' ?>" href="<?= esc($articuloUrl($post)) ?>" aria-hidden="true" tabindex="-1">
            <?= media_publica($post, '3:2', '600 × 400') ?>
          </a>
          <div>
            <h3><a class="tlink" href="<?= esc($articuloUrl($post)) ?>"><?= esc($post->titulo) ?></a></h3>
            <?php if (!empty($post->extracto)): ?>
            <p class="mread-deck"><?= esc((string) $post->extracto) ?></p>
            <?php endif; ?>
            <p class="meta"><?= esc($kicker($post)) ?> · <?= esc($fecha($post)) ?></p>
          </div>
        </li>
        <?php endforeach; ?>
      </ol>
      <?php endif; ?>
    </div>

    <aside class="latest-rail" aria-label="Publicidad y encuesta">
      <?php \App\Core\View::partial('public.ad-slot', ['publicidad' => $publicidad]); ?>

      <?php if (!empty($encuesta)): ?>
        <?php \App\Core\View::partial('public.poll', [
            'poll' => $encuesta,
            'pollId' => 'encuesta-portada',
            'pollLabel' => 'Encuesta',
            'pollEndpoint' => route('encuesta.votar'),
            'pollCorrect' => null,
            'pollCta' => 'Vota y descubre los resultados →',
        ]); ?>
      <?php endif; ?>
    </aside>
  </div>
</section>
<?php endif; ?>

<?php if ($redes !== []): ?>
<section class="wrap social" id="redes" aria-labelledby="redes-title">
  <div class="sec-head">
    <div>
      <h2 id="redes-title">Redes sociales</h2>
      <div class="sub">Lo que publicamos y lo que circula, con contexto</div>
    </div>
    <a class="more" href="<?= esc($redesUrl) ?>">Ver todas →</a>
  </div>

  <div class="social-grid">
    <?php foreach ($redes as $post): ?>
    <article class="soc">
      <a href="<?= esc($articuloUrl($post)) ?>" aria-hidden="true" tabindex="-1">
        <?= media_box($post, '1:1', '1080 × 1080') ?>
      </a>
      <span class="soc-tag"><?= esc($kicker($post)) ?></span>
      <h3><a class="tlink" href="<?= esc($articuloUrl($post)) ?>"><?= esc($post->titulo) ?></a></h3>
      <p class="meta"><?= esc($fecha($post)) ?></p>
    </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($edPrincipal): ?>
<section class="editorial" id="editorial" aria-labelledby="editorial-title">
  <div class="wrap">
    <div class="sec-head">
      <div>
        <h2 id="editorial-title">Selección editorial</h2>
        <div class="sub">Análisis y opinión · textos firmados, leídos como opinión y no como noticia</div>
      </div>
      <a class="more" href="<?= url('/blog?tipo=opinion') ?>">Ver toda la selección →</a>
    </div>

    <div class="ed-top">
      <article class="ed-split">
        <span class="kicker"><?= esc($kicker($edPrincipal)) ?></span>
        <h3><a class="tlink" href="<?= esc($articuloUrl($edPrincipal)) ?>"><?= esc($edPrincipal->titulo) ?></a></h3>
        <a href="<?= esc($articuloUrl($edPrincipal)) ?>" aria-hidden="true" tabindex="-1">
          <?= media_box($edPrincipal, '16:9', '1600 × 900') ?>
        </a>
        <div>
          <?php if (!empty($edPrincipal->extracto)): ?>
          <p class="ed-deck"><?= esc((string) $edPrincipal->extracto) ?></p>
          <?php endif; ?>
          <div class="ed-foot">
            <span class="meta">Por <?= esc($autor($edPrincipal)) ?> · <?= esc($fecha($edPrincipal)) ?></span>
            <a class="read" href="<?= esc($articuloUrl($edPrincipal)) ?>">Leer análisis →</a>
          </div>
        </div>
      </article>

      <?php if ($edMinis !== []): ?>
      <div class="ed-stack">
        <?php foreach ($edMinis as $post): ?>
        <article class="ed-mini">
          <a href="<?= esc($articuloUrl($post)) ?>" aria-hidden="true" tabindex="-1">
            <?= media_box($post, '1:1', '400 × 400') ?>
          </a>
          <div>
            <span class="kicker"><?= esc($kicker($post)) ?></span>
            <h3><a class="tlink" href="<?= esc($articuloUrl($post)) ?>"><?= esc($post->titulo) ?></a></h3>
            <p class="meta"><?= esc($fecha($post)) ?></p>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($edTarjetas !== []): ?>
    <div class="ed-cards">
      <?php foreach ($edTarjetas as $post): ?>
      <article class="ed-small">
        <a href="<?= esc($articuloUrl($post)) ?>" aria-hidden="true" tabindex="-1">
          <?= media_box($post, '3:2', '900 × 600') ?>
        </a>
        <span class="kicker"><?= esc($kicker($post)) ?></span>
        <h3><a class="tlink" href="<?= esc($articuloUrl($post)) ?>"><?= esc($post->titulo) ?></a></h3>
        <?php if (!empty($post->extracto)): ?>
        <p class="deck"><?= esc(str_limit((string) $post->extracto, 130)) ?></p>
        <?php endif; ?>
        <p class="meta"><?= esc($fecha($post)) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($edBreves !== []): ?>
    <div class="ed-bottom<?= empty($reto) ? ' no-challenge' : '' ?>">
      <div class="ed-briefs">
        <?php foreach ($edBreves as $post): ?>
        <article class="ed-small">
          <a href="<?= esc($articuloUrl($post)) ?>" aria-hidden="true" tabindex="-1">
            <?= media_box($post, '3:2', '450 × 300') ?>
          </a>
          <span class="kicker"><?= esc($kicker($post)) ?></span>
          <h3><a class="tlink" href="<?= esc($articuloUrl($post)) ?>"><?= esc($post->titulo) ?></a></h3>
          <?php if (!empty($post->extracto)): ?>
          <p class="deck"><?= esc(str_limit((string) $post->extracto, 120)) ?></p>
          <?php endif; ?>
          <p class="meta"><?= esc($fecha($post)) ?></p>
        </article>
        <?php endforeach; ?>
      </div>

      <?php if (!empty($reto)): ?>
        <?php \App\Core\View::partial('public.poll', [
            'poll' => $reto,
            'pollId' => 'reto-comunidad',
            'pollLabel' => 'Reto de la comunidad',
            'pollEndpoint' => route('reto.votar'),
            'pollCorrect' => $reto['respuesta_correcta'] ?? null,
            'pollCta' => 'Acepta el reto y comprueba tu respuesta →',
            'pollClass' => 'ed-challenge',
        ]); ?>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($investigacion !== []): ?>
<section class="inv-band" id="investigacion" aria-labelledby="inv-title">
  <div class="wrap">
    <div class="sec-head inv-head">
      <div>
        <h2 id="inv-title">Artículos de investigación</h2>
        <div class="sub">Expedientes, datos y documentos · el bloque de fondo de la edición</div>
      </div>
      <a class="more" href="<?= url('/blog?tipo=investigacion') ?>">Ver todas las investigaciones →</a>
    </div>

    <div class="inv-grid">
      <?php foreach ($investigacion as $post): ?>
      <article class="inv">
        <a href="<?= esc($articuloUrl($post)) ?>" aria-hidden="true" tabindex="-1">
          <?= media_box($post, '3:2', '1200 × 800') ?>
        </a>
        <span class="kicker"><?= esc($kicker($post)) ?></span>
        <h3><a class="tlink" href="<?= esc($articuloUrl($post)) ?>"><?= esc($post->titulo) ?></a></h3>
        <?php if (!empty($post->extracto)): ?>
        <p class="inv-deck"><?= esc(str_limit((string) $post->extracto, 150)) ?></p>
        <?php endif; ?>
        <p class="meta"><?= esc($fecha($post)) ?> · <?= esc($lectura($post)) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="newsletter" id="boletin" aria-labelledby="news-title">
  <div class="wrap newsletter-in">
    <div>
      <span class="kicker">Boletín · Edición diaria</span>
      <h2 id="news-title">Periodismo de investigación, noticias y análisis sobre Colombia y América Latina.</h2>
      <p>Suscríbete y recibe cada mañana una selección de investigaciones, noticias y análisis para entender el poder más allá de los titulares.</p>
    </div>
    <div>
      <form class="news-form" action="<?= esc(route('boletin.suscribir')) ?>" method="post" data-newsletter>
        <?= csrf_field() ?>
        <label class="skip" for="correo">Correo electrónico</label>
        <input id="correo" type="email" name="email" placeholder="tu@correo.com" autocomplete="email" required>
        <button type="submit">
          Suscribirme
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15"/><path d="m13 6 6 6-6 6"/></svg>
        </button>
      </form>
      <p class="form-note" data-form-note>Sin spam. Puedes darte de baja cuando quieras.</p>
    </div>
  </div>
</section>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'AlphaLatam — Periodismo de investigación, noticias y análisis',
    'metaDescription' => 'Periodismo de investigación, noticias y análisis sobre Colombia y América Latina. Evidencia antes que consigna.',
    'canonical' => url('/'),
    'ogType' => 'website',
    'jsonLd' => [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'AlphaLatam',
        'url' => url('/'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => url('/buscar') . '?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ],
]);
