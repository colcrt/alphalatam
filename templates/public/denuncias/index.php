<?php
declare(strict_types=1);

$sitekey = trim((string) ($_ENV['RECAPTCHA_SITE_KEY'] ?? ''));

ob_start();
?>

<div class="wrap page">
  <header class="page-head">
    <span class="kicker">Denuncia ciudadana</span>
    <h1>Comparte información con nuestro equipo</h1>
    <p class="page-deck">Si conoces hechos que podrían ser de interés público, compártelos con nosotros. Nuestro equipo editorial analizará la información y, cuando existan elementos suficientes, podrá convertirla en una investigación periodística.</p>
  </header>

  <div class="denuncia-layout">
    <div class="form-card">
      <form action="<?= esc(url('/denuncias')) ?>" method="post" class="form-grid">
        <?= csrf_field() ?>

        <div class="field field-full">
          <label for="titulo">Título de la denuncia <span class="req">*</span></label>
          <input type="text" id="titulo" name="titulo" value="<?= esc((string) old('titulo')) ?>" maxlength="255" required
                 placeholder="Ej.: Irregularidades en la contratación de obras municipales">
        </div>

        <div class="field field-full">
          <label for="hechos">Descripción de los hechos <span class="req">*</span></label>
          <textarea id="hechos" name="hechos" rows="8" minlength="50" maxlength="10000" required
                    placeholder="Describe con detalle qué ocurrió, cuándo, quiénes participaron y por qué consideras que es un caso de interés público. Incluye cifras, fechas y nombres si los conoces."><?= esc((string) old('hechos')) ?></textarea>
          <p class="help">Mínimo 50 caracteres. Cuanto más preciso el relato, mejor podemos evaluarlo.</p>
        </div>

        <div class="field field-full">
          <label for="evidencias">Enlaces de evidencia <span class="help">(opcional, una URL por línea)</span></label>
          <textarea id="evidencias" name="evidencias" rows="4" maxlength="4000"
                    placeholder="https://ejemplo.com/documento.pdf&#10;https://ejemplo.com/noticia"><?= esc((string) old('evidencias')) ?></textarea>
        </div>

        <div class="field field-full">
          <label for="email_contacto">Correo de contacto <span class="help">(opcional)</span></label>
          <input type="email" id="email_contacto" name="email_contacto" value="<?= esc((string) old('email_contacto')) ?>" maxlength="255"
                 placeholder="tu@correo.com">
          <p class="help">Solo lo usamos si necesitamos pedirte más información. Nunca se publica.</p>
        </div>

        <div class="field field-full">
          <label class="check-row" for="acepta_terminos">
            <input type="checkbox" id="acepta_terminos" name="acepta_terminos" value="1" required>
            <span>
              Declaro que la información que proporciono es veraz según mi conocimiento y acepto los
              <a href="<?= url('/legal/terminos-y-condiciones') ?>">términos y condiciones</a> y la
              <a href="<?= url('/legal/politica-privacidad') ?>">política de privacidad</a>.
              Entiendo que la publicación de los hechos queda a criterio del equipo editorial.
              <span class="req">*</span>
            </span>
          </label>
        </div>

        <?php if ($sitekey !== ''): ?>
        <div class="field field-full">
          <div class="g-recaptcha" data-sitekey="<?= esc($sitekey) ?>"></div>
        </div>
        <?php endif; ?>

        <div class="field-full">
          <button type="submit" class="btn-primary">Enviar denuncia</button>
        </div>
      </form>
    </div>

    <aside class="form-aside">
      <h2>Cómo funciona</h2>
      <p><strong>1. Comparte la información.</strong> Cuéntanos lo ocurrido con el mayor detalle posible. Si tienes documentos, enlaces o material que ayude a entender el caso, inclúyelo.</p>
      <p><strong>2. La revisamos.</strong> El equipo editorial analiza cada envío y verifica la información disponible.</p>
      <p><strong>3. Investigamos y publicamos.</strong> Cuando el caso está sustentado y supera la verificación, elaboramos un artículo bajo nuestra responsabilidad editorial.</p>

      <h2>Confidencialidad</h2>
      <p>Tu correo es opcional y solo se usa para comunicarnos contigo. No se publica ni se comparte con terceros. No almacenamos tu dirección IP.</p>
      <p>Si prefieres escribir directamente, hazlo a <a href="mailto:<?= esc(contacto_email()) ?>"><?= esc(contacto_email()) ?></a>.</p>
      <p class="legal-note">La decisión de investigar o publicar corresponde exclusivamente a nuestro equipo editorial.</p>
    </aside>
  </div>
</div>

<?php if ($sitekey !== ''): ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Denuncia ciudadana — AlphaLatam',
    'metaDescription' => 'Envía hechos de presunta corrupción o de interés público para que nuestro equipo editorial los revise e investigue.',
    'canonical' => url('/denuncias'),
    'breadcrumbs' => [
        ['nombre' => 'Denuncias', 'url' => ''],
    ],
]);
