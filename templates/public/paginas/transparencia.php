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
        <h1>Transparencia</h1>
        <p class="page-deck">Quiénes somos, cómo nos financiamos y cómo trabajamos.</p>
      </header>

      <div class="prose">
        <h2>Nuestro compromiso</h2>
        <p>Creemos que la transparencia es fundamental para la credibilidad periodística. Por ello, hacemos público cómo operamos, quiénes somos y cómo financiamos nuestro trabajo.</p>

        <h2>Financiamiento</h2>
        <p>Nuestro financiamiento proviene de:</p>
        <ul>
          <li>Cuotas de suscripción de lectores.</li>
          <li>Donaciones de fundaciones sin fines de lucro.</li>
          <li>Ventas de sindicación de contenido.</li>
        </ul>
        <p>No aceptamos financiamiento de gobiernos, partidos políticos ni empresas que puedan comprometer nuestra independencia editorial.</p>

        <h2>Equipo</h2>
        <p>Nuestro equipo está compuesto por periodistas profesionales con experiencia en investigación. Cada miembro declara posibles conflictos de interés.</p>

        <h2>Métodos</h2>
        <p>Utilizamos bases de datos públicas, solicitudes de acceso a la información, entrevistas en profundidad y análisis documental. Nuestros métodos están disponibles para consulta.</p>

        <h2>Contacto</h2>
        <p>Para consultas sobre nuestra operación y transparencia, puede escribirnos a <a href="mailto:<?= esc(contacto_email()) ?>"><?= esc(contacto_email()) ?></a>.</p>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Transparencia — AlphaLatam',
    'metaDescription' => 'Financiamiento, equipo y métodos de AlphaLatam.',
    'canonical' => url('/legal/transparencia'),
    'breadcrumbs' => [
        ['nombre' => 'Transparencia', 'url' => ''],
    ],
]);
