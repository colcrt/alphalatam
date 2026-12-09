<?php
declare(strict_types=1);

ob_start();
?>

<div class="wrap page">
  <div class="legal-layout">
    <?php \App\Core\View::partial('public.legal-nav'); ?>

    <div class="legal-body">
      <header class="page-head">
        <span class="kicker">Legal</span>
        <h1>Términos y condiciones</h1>
        <p class="page-deck">Términos de uso, propiedad intelectual y responsabilidad.</p>
      </header>

      <div class="prose">
        <h2>Términos de uso</h2>
        <p>Al acceder y utilizar este sitio web, usted acepta los siguientes términos y condiciones. Si no está de acuerdo con alguno de estos términos, le recomendamos no utilizar el sitio.</p>

        <h2>Propiedad intelectual</h2>
        <p>Todo el contenido publicado en este sitio, incluyendo textos, imágenes, gráficos y logotipos, está protegido por las leyes de propiedad intelectual. Su uso está permitido únicamente con fines informativos y educativos, citando la fuente.</p>

        <h2>Responsabilidad</h2>
        <p>La información proporcionada en este sitio tiene carácter informativo. Nos esforzamos por mantener la precisión de los datos, pero no garantizamos la completitud o exactitud de la información publicada.</p>

        <h2>Enlaces externos</h2>
        <p>Este sitio puede contener enlaces a sitios web de terceros. No nos hacemos responsables del contenido o prácticas de privacidad de dichos sitios.</p>

        <h2>Contacto</h2>
        <p>Para consultas legales, puede escribirnos a <a href="mailto:<?= esc(contacto_email()) ?>"><?= esc(contacto_email()) ?></a>.</p>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Términos y condiciones — AlphaLatam',
    'metaDescription' => 'Términos de uso, propiedad intelectual y responsabilidad de AlphaLatam.',
    'canonical' => url('/legal/terminos-y-condiciones'),
    'breadcrumbs' => [
        ['nombre' => 'Términos y condiciones', 'url' => ''],
    ],
]);
