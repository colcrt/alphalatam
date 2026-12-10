<?php
declare(strict_types=1);

$emailContacto = contacto_email();

ob_start();
?>

<div class="wrap page">
  <div class="legal-layout">
    <?php \App\Core\View::partial('public.legal-nav'); ?>

    <div class="legal-body">
      <header class="page-head">
        <span class="kicker">Legal</span>
        <h1>Política de cookies de AlphaLatam</h1>
        <p class="page-deck">Qué tecnologías usamos, para qué sirven y cómo puedes aceptarlas o rechazarlas.</p>
        <p class="updated">Versión 1.0 · Vigencia desde 10 de diciembre de 2026</p>
      </header>

      <div class="prose">
        <h2>1. Qué son y a qué sitio se aplica esta política</h2>
        <p>AlphaLatam utiliza cookies y, cuando corresponda, tecnologías similares en <a href="https://alphalatam.click/">https://alphalatam.click/</a>. Una cookie guarda información en tu navegador. Otros mecanismos, como el almacenamiento local o las etiquetas de medición, pueden recordar preferencias o enviar información sobre una visita. Las cookies de sesión suelen eliminarse al cerrar la sesión del navegador. Las persistentes tienen un plazo de vencimiento o se eliminan antes si tú o el servicio las borran.</p>
        <p>El responsable del tratamiento es el identificado en nuestra <a href="<?= url('/legal/politica-privacidad') ?>">Política de privacidad</a>. En ella puedes consultar sus datos de contacto, la información sobre proveedores y transferencias internacionales y el procedimiento para ejercer tus derechos.</p>

        <h2>2. Para qué utilizamos estas tecnologías</h2>
        <p><strong>Necesarias.</strong> Permiten operar el sitio, proteger formularios, mantener una sesión cuando inicias sesión y recordar tu elección de cookies. Se limitan a lo necesario para esas funciones. Si bloqueas estas cookies desde tu navegador, algunas funciones pueden verse afectadas.</p>
        <p><strong>Medición opcional.</strong> Si eliges esta categoría, AlphaLatam puede usar Google Analytics para medir el tráfico y el uso del sitio. Según la configuración habilitada, la herramienta puede tratar identificadores del navegador, información técnica, la página visitada y eventos de interacción para producir estadísticas de audiencia. Los informes pueden ser agregados aunque los datos utilizados para generarlos incluyan identificadores.</p>
        <p><strong>Publicidad opcional.</strong> Si eliges esta categoría, AlphaLatam puede usar Google AdSense para mostrar anuncios, medir su rendimiento y prevenir tráfico inválido en los espacios publicitarios. Cuando se ofrezca publicidad personalizada, se informará esa finalidad y se activará únicamente con la autorización aplicable. Según la modalidad autorizada y la configuración del navegador, Google y los proveedores publicitarios identificados en el panel pueden tratar identificadores y datos de interacción con anuncios. El panel indicará qué opciones publicitarias están disponibles.</p>
        <p><strong>Integraciones externas.</strong> Si una página incorpora un video u otro contenido de terceros que requiere tecnologías opcionales, se te informará antes de cargarlo y podrás elegir si activarlo. Al seguir un enlace a otro sitio, se aplican las reglas de ese sitio.</p>

        <h2>3. Proveedores y duración</h2>
        <p>El inventario de «Configurar cookies» identifica las tecnologías activas e indica, para cada una, su nombre, función, proveedor o dominio, categoría y duración. Los plazos dependen de la configuración del sitio y de las tecnologías habilitadas. Los datos ya obtenidos se conservan conforme a la finalidad informada y a la Política de privacidad. El vencimiento de una cookie y la conservación de la información ya recogida tienen plazos distintos.</p>
        <p>Puedes consultar cómo usa Google los datos en sitios que utilizan sus servicios, cómo usa Google las cookies y revisar las preferencias de publicidad de tu cuenta en Mi centro de anuncios. Las preferencias de tu cuenta en Google se administran por separado de las de AlphaLatam.</p>

        <details class="cookie-inventory" style="margin-block:1.4em">
          <summary>Ver inventario de cookies</summary>
          <?php \App\Core\View::partial('public.cookie-inventory'); ?>
        </details>

        <h2>4. Cómo aceptar, rechazar o cambiar tu elección</h2>
        <p>En el aviso de cookies puedes aceptar las categorías opcionales, rechazarlas o elegirlas por separado. Las opciones están desactivadas de inicio. AlphaLatam activará las tecnologías opcionales sujetas a autorización después de una elección afirmativa para la finalidad correspondiente. Seguir navegando, cerrar el aviso o ignorarlo deja las opciones sin autorizar. Puedes seguir leyendo los contenidos abiertos y solicitar el boletín gratuito aunque rechaces todas las categorías opcionales.</p>
        <p>Para cambiar o retirar tu autorización, abre «Configurar cookies» en el pie de página y guarda la nueva elección. La retirada detiene la activación y el uso posterior de las tecnologías que dependían de esa autorización. Los datos recogidos antes de la retirada se rigen por la Política de privacidad. Puedes bloquear o eliminar cookies desde el navegador. Si borras la preferencia guardada o cambias de navegador o dispositivo, puede ser necesario elegir de nuevo.</p>
        <p><button type="button" class="btn-ghost" data-cookie-settings>Configurar cookies</button></p>

        <h2>5. Derechos, contacto y cambios</h2>
        <p>Si el uso de cookies implica tratar datos personales, puedes ejercer tus derechos de acceso, actualización, rectificación, supresión y revocación en los términos legales. Escribe a <a href="mailto:<?= esc($emailContacto) ?>"><?= esc($emailContacto) ?></a> o consulta los plazos y el procedimiento en la Política de privacidad. La Ley 1581 de 2012 y el Decreto 1074 de 2015 se aplican al tratamiento de datos personales en los términos que establecen.</p>
        <p>Publicaremos la versión vigente en esta página. Si incorporamos una finalidad nueva o cambia una condición que requiere renovar tu autorización, te informaremos y solicitaremos tu decisión antes de activar el tratamiento correspondiente.</p>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Política de cookies — AlphaLatam',
    'metaDescription' => 'Política de cookies de AlphaLatam: categorías, proveedores, duración y cómo aceptar, rechazar o cambiar tu elección.',
    'canonical' => url('/legal/politica-cookies'),
    'breadcrumbs' => [
        ['nombre' => 'Política de cookies', 'url' => ''],
    ],
]);
