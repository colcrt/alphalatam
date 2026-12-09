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
        <h1>Quiénes somos</h1>
        <p class="page-deck">Periodismo de investigación independiente, enfocado en Colombia y con cobertura de hechos relevantes en América Latina.</p>
      </header>

      <div class="prose">
        <p>AlphaLatam es un medio de investigación periodística independiente, enfocado principalmente en Colombia y con cobertura de hechos relevantes en América Latina. Nuestro trabajo se concentra especialmente en la investigación, seguimiento y análisis de casos de corrupción, abuso de poder y otros asuntos de interés público.</p>
        <p>También cubrimos hechos noticiosos relevantes, buscando aportar contexto, verificar información y explicar lo que ocurre más allá de la noticia inmediata.</p>

        <h2>Nuestra misión</h2>
        <p>AlphaLatam existe para ayudar a las personas a comprender lo que realmente está ocurriendo. Investigamos, verificamos, contextualizamos y conectamos información para revelar los hechos, relaciones e intereses que pueden quedar ocultos detrás de las noticias.</p>
        <p>Nuestro principal foco es la corrupción, el abuso de poder y el uso de los recursos públicos en Colombia, sin dejar de cubrir otros hechos relevantes para la sociedad. Trabajamos con independencia editorial, evidencia y rigor para ofrecer información que no solo informe, sino que permita a nuestros lectores entender, cuestionar y tomar decisiones con mayor conocimiento.</p>

        <h2>Nuestra visión</h2>
        <p>Ser un medio de referencia en Colombia, reconocido por la calidad de sus investigaciones, la transparencia de su trabajo y la confianza de sus lectores, demostrando que un medio independiente puede ser relevante y generar impacto sin renunciar al rigor, la evidencia y la responsabilidad con la sociedad.</p>

        <h2>Nuestros valores</h2>
        <ul>
          <li><strong>Independencia:</strong> nuestro trabajo editorial es independiente de cualquier grupo político o económico.</li>
          <li><strong>Veracidad:</strong> cada dato publicado es verificado y documentado con fuentes confiables.</li>
          <li><strong>Transparencia:</strong> operamos con total apertura sobre nuestros métodos y fuentes.</li>
          <li><strong>Compromiso social:</strong> nuestro trabajo está al servicio de la ciudadanía.</li>
        </ul>

        <h2>Contacto</h2>
        <p>Para prensa, colaboraciones o consultas institucionales, puede escribirnos a <a href="mailto:<?= esc(contacto_email()) ?>"><?= esc(contacto_email()) ?></a>.</p>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Quiénes somos — AlphaLatam',
    'metaDescription' => 'AlphaLatam es un medio de investigación periodística independiente enfocado en Colombia y América Latina.',
    'canonical' => url('/legal/quienes-somos'),
    'breadcrumbs' => [
        ['nombre' => 'Quiénes somos', 'url' => ''],
    ],
]);
