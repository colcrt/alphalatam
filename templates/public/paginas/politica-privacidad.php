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
        <h1>Política de privacidad de AlphaLatam</h1>
        <p class="page-deck">Qué datos tratamos, para qué los usamos y cómo ejercer tus derechos.</p>
        <p class="updated">Versión 1.0 · Vigencia desde 10 de diciembre de 2026</p>
      </header>

      <div class="prose">
        <h2>1. Responsable y alcance</h2>
        <p>El responsable del tratamiento de datos personales del sitio <a href="https://alphalatam.click/">https://alphalatam.click/</a> es Primera Voz, con domicilio en Bogotá, Colombia. El correo de contacto es <a href="mailto:<?= esc($emailContacto) ?>"><?= esc($emailContacto) ?></a>. En esta política, «AlphaLatam» identifica al medio y al responsable antes indicado. La persona encargada de atender consultas y reclamos de datos personales puede contactarse en <a href="mailto:<?= esc($emailContacto) ?>"><?= esc($emailContacto) ?></a>. El titular es la persona a quien corresponden los datos.</p>
        <p>Esta política se aplica a los datos personales tratados para operar el sitio, enviar su boletín gratuito, atender comunicaciones y ofrecer las funciones descritas a continuación. Se rige por la Ley 1581 de 2012 y el Decreto 1074 de 2015. Los archivos de información periodística y otros contenidos editoriales tienen el tratamiento indicado en el numeral 5.</p>

        <h2>2. Qué datos usamos y para qué</h2>
        <p><strong>Boletín informativo gratuito.</strong> Cuando lo solicitas, tratamos tu correo electrónico o el dato de contacto necesario para el canal informativo que hayas elegido expresamente entre los que AlphaLatam tenga habilitados. Usamos ese dato para gestionar tu alta, enviarte noticias, investigaciones y otras publicaciones de AlphaLatam por ese canal, atender incidencias de entrega y registrar tus preferencias y tu baja. Podemos conservar constancia de cuándo, cómo y para qué autorizaste el envío. La suscripción al boletín es gratuita. Puedes darte de baja por el enlace del correo, por el mecanismo de baja del canal habilitado o escribiendo a <a href="mailto:<?= esc($emailContacto) ?>"><?= esc($emailContacto) ?></a>. Si en el futuro ofrecemos recibir promociones o invitaciones comerciales, te pediremos una autorización opcional específica. La elección de un canal para el boletín se aplica a ese canal.</p>
        <p><strong>Cuenta y acceso.</strong> Cuando exista registro habilitado para ti, tratamos el nombre y correo que proporciones, y los datos de autenticación y registros técnicos de acceso que resulten necesarios para crear y administrar la cuenta, recuperar su acceso, protegerla y atender solicitudes relacionadas. Para leer los artículos de acceso abierto puedes navegar sin crear una cuenta. Si se habilitan comentarios públicos, se te informará qué nombre y contenido serán visibles antes de publicar.</p>
        <p><strong>Contacto y solicitudes.</strong> Si nos escribes, usamos tus datos de contacto, el contenido del mensaje y los soportes pertinentes para atenderte, verificar tu identidad cuando haga falta, tramitar tu petición y conservar constancia de la respuesta. Las solicitudes de rectificación periodística se atienden conforme a los Términos y condiciones. La rectificación de datos en registros operativos se tramita según el numeral 8 de esta política.</p>
        <p><strong>Navegación y seguridad.</strong> Según la configuración del sitio, los sistemas técnicos pueden tratar dirección IP, tipo de navegador, datos de sesión, fecha y hora de acceso, páginas solicitadas y eventos de seguridad. Los datos necesarios para el funcionamiento se usan para prestar la función solicitada, proteger sesiones y formularios, detectar abusos y diagnosticar fallas. La medición opcional y la publicidad se regulan en el numeral 4.</p>
        <p><strong>Sondeos y participación.</strong> Las respuestas que envíes en consultas o sondeos se usan para contabilizar la participación y, cuando proceda, comunicar resultados de forma agregada. AlphaLatam evitará vincular las respuestas con tu cuenta, correo u otros identificadores cuando esa vinculación sea innecesaria. Si una respuesta permite identificarte y revela tu orientación política, constituye un dato sensible y se aplican las garantías del numeral 6.</p>

        <h2>3. Cómo solicitamos y guardamos la autorización</h2>
        <p>Salvo excepción legal, AlphaLatam solicita una autorización previa e informada para tratar tus datos personales. Al solicitarla, indica quién es el responsable, qué datos pide, para qué los usará, cómo ejercer tus derechos y, cuando corresponda, qué respuestas son facultativas. Puedes manifestar tu decisión mediante una casilla desmarcada u otra acción inequívoca e informada que permita dejar constancia. AlphaLatam conserva evidencia de la autorización para consulta posterior.</p>
        <p>La aceptación de las reglas del sitio y la autorización para tratar datos cumplen funciones distintas. La mera navegación y el silencio carecen de valor como autorización. El boletín, el eventual envío de publicidad y los tratamientos opcionales de medición o publicidad digital se gestionan según sus finalidades y mediante elecciones diferenciadas. La negativa a una finalidad opcional permite seguir accediendo a las funciones que no dependan de ella.</p>

        <h2>4. Cookies, medición y publicidad</h2>
        <p>El sitio puede usar tecnologías necesarias para la sesión, la seguridad y la aplicación de tus preferencias. Si se usan servicios de medición de audiencia o publicidad que impliquen tratamiento de datos personales, se informarán sus finalidades, sus proveedores y las opciones disponibles en la Política de cookies. Cuando corresponda autorización para medición opcional, publicidad personalizada o perfilamiento, las tecnologías respectivas se activarán después de tu elección y podrás rechazar o revocar la autorización mediante el control de preferencias. Las interacciones con enlaces o servicios externos pueden dar lugar a tratamientos propios de esos terceros.</p>

        <h2>5. Información periodística y canal de denuncias</h2>
        <p>El formulario de denuncias permite aportar un título, un relato y, voluntariamente, enlaces de soporte y un correo de contacto. El equipo usa estos datos para valorar la información, contrastarla y decidir si amerita investigación. Si dejas tu correo, se usará para contactarte sobre el envío. AlphaLatam lo mantiene fuera de la publicación y protege la identidad de sus fuentes conforme a la reserva constitucional aplicable. El relato, los enlaces o sus metadatos podrían permitir identificar a quien aporta la información, incluso si decide omitir su correo.</p>
        <p>Comparte solo información pertinente que puedas facilitar lícitamente. Si tu seguridad o la de otra persona puede verse afectada, pide instrucciones antes de enviar detalles sensibles. Cuando investiguemos, podremos contrastar información con documentos, fuentes públicas lícitas y testimonios, con el alcance necesario para la finalidad periodística.</p>
        <p>Las bases de datos y los archivos de información periodística y otros contenidos editoriales están comprendidos en la excepción del artículo 2, literal d), de la Ley 1581. Se rigen por las garantías constitucionales, la reserva de las fuentes cuando proceda y los principios de protección de datos aplicables. Los registros operativos de cuentas, boletín, analítica, publicidad y atención quedan sujetos al régimen general según la finalidad de cada tratamiento.</p>

        <h2>6. Datos sensibles y datos de menores de edad</h2>
        <p>Los datos sensibles, como los relativos a la salud, la vida sexual, las convicciones o la orientación política, se tratan cuando existe una habilitación legal. Si se requiere autorización, se solicitará de forma explícita, se explicará la finalidad y se indicará que responder es facultativo. AlphaLatam evita pedir datos sensibles para el boletín y el registro ordinario. Las respuestas identificables de sondeos políticos se utilizarán únicamente para la finalidad lícitamente informada y tendrán acceso restringido.</p>
        <p>El tratamiento de datos personales de niños, niñas y adolescentes se sujetará a su interés superior y al respeto de sus derechos prevalentes. Cuando proceda, se obtendrá la autorización del representante legal y se escuchará al menor según su madurez y autonomía. Quien ejerza su representación puede usar el canal del numeral 8 para consultar o solicitar medidas sobre sus datos en registros operativos. En publicaciones periodísticas que involucren a menores, se aplicarán las garantías de intimidad, identidad y protección previstas por la ley.</p>

        <h2>7. Proveedores, seguridad y conservación</h2>
        <p>Para operar el sitio y el boletín, AlphaLatam puede contratar proveedores que presten servicios de alojamiento, seguridad, correo, soporte y, cuando corresponda, medición o publicidad. El acceso debe limitarse a la información necesaria para la función informada. Los encargados que actúen por cuenta de AlphaLatam estarán sujetos a instrucciones y a obligaciones de seguridad y confidencialidad. Los terceros que decidan sobre sus propios tratamientos deberán identificarse conforme al régimen aplicable. Cuando exista un deber legal de entregar datos a una autoridad competente, se atenderá dentro del alcance de dicho deber y con respeto de las reservas legales.</p>
        <p>Si un proveedor trata datos por cuenta de AlphaLatam fuera de Colombia, la transmisión internacional se sujetará a las garantías aplicables, incluido el contrato de transmisión en los casos previstos por el Decreto 1074. Si los datos se envían a otro responsable en el exterior, la transferencia se realizará únicamente cuando se cumplan los requisitos aplicables del artículo 26 de la Ley 1581.</p>
        <p>AlphaLatam aplicará medidas técnicas, humanas y administrativas razonables para prevenir alteraciones, pérdidas, accesos y usos indebidos. Restringirá el acceso a los datos según las funciones de cada persona, protegerá los canales a través de los cuales se atienden solicitudes y gestionará los incidentes conforme a sus deberes legales.</p>
        <p>Las bases de datos estarán vigentes durante el tiempo necesario para cumplir sus finalidades y las obligaciones legales aplicables. El contacto del boletín se usa para los envíos mientras la suscripción esté activa. Tras la baja, podrá conservarse un registro mínimo y restringido para respetar tu decisión y acreditar la gestión. Los datos de cuenta se conservan mientras esté activa y luego durante el tiempo necesario para atender obligaciones o reclamaciones. Los datos de atención y seguridad se mantienen según la finalidad, el riesgo y los plazos legales aplicables. Al cesar la finalidad y el deber de conservación, los datos se suprimen o se anonimizan de manera efectiva. Los archivos periodísticos se evalúan según su finalidad editorial y los derechos de las personas afectadas.</p>

        <h2>8. Tus derechos y cómo ejercerlos</h2>
        <p>Puedes conocer, actualizar y rectificar tus datos, acceder a ellos gratuitamente en los términos legales, solicitar prueba de tu autorización cuando proceda, pedir información sobre el uso de tus datos y solicitar la supresión o revocar la autorización en los casos previstos por la ley. También puedes presentar queja ante la Superintendencia de Industria y Comercio (SIC) una vez agotada la consulta o el reclamo previo conforme al artículo 16 de la Ley 1581.</p>
        <p>Escribe a <a href="mailto:<?= esc($emailContacto) ?>"><?= esc($emailContacto) ?></a> para presentar tu solicitud. Identifica el dato o servicio y proporciona un medio de respuesta. Si presentas un reclamo, incluye tu identificación, los hechos, una dirección de respuesta y los documentos que quieras hacer valer. Si actúas por otra persona, acredita tu facultad para representarla. AlphaLatam solicitará únicamente la información razonablemente necesaria para comprobar tu legitimación y proteger los datos de terceros.</p>
        <p><strong>Consultas.</strong> Se responden dentro de diez días hábiles desde su recibo. Si se requiere más tiempo, se informarán las razones y la fecha de respuesta, que podrá extenderse hasta cinco días hábiles después del vencimiento del plazo inicial.</p>
        <p><strong>Reclamos.</strong> Se atienden dentro de quince días hábiles contados desde el día siguiente al de su recibo. Si se requiere más tiempo, se informarán las razones y la fecha de respuesta, con un máximo de ocho días hábiles adicionales. Si falta información, AlphaLatam enviará un requerimiento para completarla dentro de los cinco días siguientes al recibo del reclamo. Si pasan dos meses desde el requerimiento sin completarla, se entenderá desistido el reclamo. Si el receptor carece de competencia, lo trasladará dentro de los dos días hábiles siguientes e informará al interesado. Una vez recibido el reclamo completo, el registro correspondiente se marcará como «reclamo en trámite» y se indicará su motivo dentro de los dos días hábiles siguientes. La anotación se mantendrá hasta decidirlo.</p>
        <p>Cuando exista un deber legal o contractual de conservar datos, la supresión o revocación se resolverá con sujeción a ese deber y al alcance necesario para cumplirlo. Si agotaste el trámite previo y deseas presentar una queja, puedes hacerlo ante la Superintendencia de Industria y Comercio.</p>

        <h2>9. Vigencia y cambios</h2>
        <p>Esta política entra en vigor en la fecha indicada al comienzo. AlphaLatam publicará la versión vigente en el sitio y comunicará oportunamente los cambios sustanciales por un medio eficaz antes de implementarlos. Cuando el cambio de finalidad u otra circunstancia exija una nueva autorización, la solicitará antes de realizar ese tratamiento.</p>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Política de privacidad — AlphaLatam',
    'metaDescription' => 'Política de privacidad de AlphaLatam: datos que tratamos, cookies, información periodística y derechos del titular.',
    'canonical' => url('/legal/politica-privacidad'),
    'breadcrumbs' => [
        ['nombre' => 'Política de privacidad', 'url' => ''],
    ],
]);
