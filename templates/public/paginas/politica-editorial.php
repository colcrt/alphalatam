<?php
declare(strict_types=1);

ob_start();
?>

<div class="wrap page">
  <div class="legal-layout">
    <?php \App\Core\View::partial('public.legal-nav'); ?>

    <div class="legal-body">
      <header class="page-head">
        <span class="kicker">Institucional</span>
        <h1>Política editorial</h1>
        <p class="page-deck">Cómo seleccionamos, verificamos y editamos lo que publicamos.</p>
      </header>

      <div class="prose">
        <h2>Principios editoriales</h2>
        <p>Nuestro trabajo se rige por los más altos estándares del periodismo de investigación. Cada publicación pasa por un riguroso proceso de verificación y edición.</p>

        <h2>Proceso de verificación</h2>
        <ul>
          <li>Verificación de fuentes documentales.</li>
          <li>Cruce de información con múltiples fuentes.</li>
          <li>Revisión legal antes de la publicación.</li>
          <li>Edición por al menos dos profesionales.</li>
        </ul>

        <h2>Fuentes</h2>
        <p>Utilizamos fuentes públicas, documentos oficiales, bases de datos gubernamentales y testimonios verificados. Todas nuestras fuentes son documentadas y archivadas.</p>

        <h2>Correcciones</h2>
        <p>Si detecta un error en nuestra información, por favor contáctenos. Publicaremos correcciones de manera transparente y oportuna.</p>

        <h2>Ética periodística</h2>
        <p>Respetamos los principios de la Declaración de Principios de la Sociedad Interamericana de Prensa. Nuestro trabajo es independiente, imparcial y al servicio de la verdad.</p>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Política editorial — AlphaLatam',
    'metaDescription' => 'Principios, verificación, fuentes y correcciones de AlphaLatam.',
    'canonical' => url('/legal/politica-editorial'),
    'breadcrumbs' => [
        ['nombre' => 'Política editorial', 'url' => ''],
    ],
]);
