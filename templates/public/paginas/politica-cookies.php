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
        <h1>Política de cookies</h1>
        <p class="page-deck">Qué cookies usa este sitio, para qué sirven y cómo puedes controlarlas.</p>
        <p class="updated">Última actualización: <?= date('d/m/Y') ?></p>
      </header>

      <div class="prose">
        <p>Esta política explica qué son las cookies, cuáles utiliza AlphaLatam y cómo puedes gestionarlas. Se complementa con nuestra <a href="<?= url('/legal/politica-privacidad') ?>">política de privacidad</a>.</p>

        <h2>Qué son las cookies</h2>
        <p>Las cookies son pequeños archivos de texto que un sitio web guarda en tu navegador. Permiten recordar información sobre tu visita, como tus preferencias o si has iniciado sesión, y facilitan el funcionamiento de servicios de terceros.</p>

        <h2>Cookies que utilizamos</h2>
        <p>Este sitio utiliza las siguientes categorías:</p>
        <ul>
          <li><strong>Cookies técnicas o necesarias:</strong> permiten el funcionamiento básico del sitio, como mantener la sesión iniciada, recordar preferencias de navegación y proteger los formularios. Sin ellas, algunas funciones no estarían disponibles.</li>
          <li><strong>Cookies de medición:</strong> utilizamos Google Analytics para conocer de forma agregada cuántas personas visitan el sitio y qué contenidos resultan más útiles. Esta información nos ayuda a mejorar la experiencia de lectura.</li>
          <li><strong>Cookies publicitarias:</strong> el sitio muestra publicidad a través de Google AdSense. Google y sus socios pueden utilizar cookies para mostrar anuncios basados en visitas anteriores a este u otros sitios, y para medir el rendimiento de los anuncios.</li>
        </ul>

        <h2>Cookies de terceros</h2>
        <p>Los servicios de Google (Analytics y AdSense) son prestados por terceros y se rigen por sus propias políticas. Puedes consultar cómo utiliza Google las cookies en <a href="https://policies.google.com/technologies/cookies?hl=es" target="_blank" rel="noopener">policies.google.com</a> y gestionar la publicidad personalizada en <a href="https://adssettings.google.com/" target="_blank" rel="noopener">adssettings.google.com</a>.</p>

        <h2>Cómo gestionar o desactivar las cookies</h2>
        <p>Puedes aceptar, bloquear o eliminar las cookies desde la configuración de tu navegador. Ten en cuenta que, si bloqueas las cookies necesarias, algunas partes del sitio pueden dejar de funcionar correctamente.</p>
        <ul>
          <li>Chrome: Configuración › Privacidad y seguridad › Cookies y otros datos de sitios.</li>
          <li>Firefox: Configuración › Privacidad y seguridad › Cookies y datos del sitio.</li>
          <li>Edge: Configuración › Cookies y permisos del sitio.</li>
          <li>Safari: Preferencias › Privacidad › Gestionar datos de sitios web.</li>
        </ul>

        <h2>Cambios en esta política</h2>
        <p>Podemos actualizar esta política cuando cambien los servicios que utilizamos o la normativa aplicable. La versión vigente será siempre la publicada en esta página, con su fecha de última actualización.</p>

        <h2>Contacto</h2>
        <p>Si tienes preguntas sobre el uso de cookies, puedes escribirnos a <a href="mailto:<?= esc(contacto_email()) ?>"><?= esc(contacto_email()) ?></a>.</p>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Política de cookies — AlphaLatam',
    'metaDescription' => 'Política de cookies de AlphaLatam: cookies técnicas, de medición y publicitarias, y cómo gestionarlas.',
    'canonical' => url('/legal/politica-cookies'),
    'breadcrumbs' => [
        ['nombre' => 'Política de cookies', 'url' => ''],
    ],
]);
