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
        <h1>Política de privacidad</h1>
        <p class="page-deck">Qué datos recopilamos, para qué los usamos y cómo ejercer tus derechos.</p>
        <p class="updated">Última actualización: <?= date('d/m/Y') ?></p>
      </header>

      <div class="prose">
        <h2>Información que recopilamos</h2>
        <p>Recopilamos información que usted nos proporciona directamente, como:</p>
        <ul>
          <li>Nombre y correo electrónico al registrarse.</li>
          <li>Comentarios en publicaciones.</li>
          <li>Información de contacto al enviarnos mensajes.</li>
        </ul>

        <h2>Uso de la información</h2>
        <p>Utilizamos su información para:</p>
        <ul>
          <li>Proporcionar y mejorar nuestros servicios.</li>
          <li>Enviar notificaciones sobre nuevas publicaciones.</li>
          <li>Responder a sus consultas y comentarios.</li>
          <li>Garantizar la seguridad de la plataforma.</li>
        </ul>

        <h2>Cookies</h2>
        <p>Utilizamos cookies para mejorar su experiencia de navegación. Puede configurar su navegador para rechazar cookies, aunque esto podría afectar la funcionalidad del sitio.</p>

        <h2>Sus derechos</h2>
        <p>Usted tiene derecho a:</p>
        <ul>
          <li>Acceder a su información personal.</li>
          <li>Solicitar la corrección de datos inexactos.</li>
          <li>Solicitar la eliminación de su información.</li>
          <li>Oponerse al procesamiento de sus datos.</li>
        </ul>

        <h2>Seguridad</h2>
        <p>Implementamos medidas de seguridad técnicas y organizativas para proteger su información contra acceso no autorizado, alteración, divulgación o destrucción.</p>

        <h2>Cambios en esta política</h2>
        <p>Nos reservamos el derecho de actualizar esta política de privacidad. Los cambios serán publicados en esta página con la fecha de última actualización.</p>

        <h2>Contacto</h2>
        <p>Para consultas sobre esta política de privacidad o sobre el tratamiento de sus datos personales, puede escribirnos a <a href="mailto:<?= esc(contacto_email()) ?>"><?= esc(contacto_email()) ?></a>.</p>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Política de privacidad — AlphaLatam',
    'metaDescription' => 'Política de privacidad de AlphaLatam: datos, cookies y derechos del usuario.',
    'canonical' => url('/legal/politica-privacidad'),
    'breadcrumbs' => [
        ['nombre' => 'Política de privacidad', 'url' => ''],
    ],
]);
