<?php
declare(strict_types=1);

$mostrarRecaptcha = !empty($_showRecaptcha);

ob_start();
?>

<div class="wrap auth-wrap">
  <div class="auth-card">
    <div class="auth-head">
      <span class="kicker">Acceso</span>
      <h1>Iniciar sesión</h1>
      <p>Ingresa a tu cuenta para gestionar el sitio y participar en la comunidad.</p>
    </div>

    <div class="auth-body">
      <form method="post" action="<?= url('/login') ?>" class="auth-form">
        <?= csrf_field() ?>

        <div class="field">
          <label for="email">Correo electrónico</label>
          <input type="email" id="email" name="email" value="<?= esc((string) old('email')) ?>" required autofocus autocomplete="email">
        </div>

        <div class="field">
          <label for="password">Contraseña</label>
          <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>

        <?php if ($mostrarRecaptcha): ?>
        <div class="field">
          <div class="g-recaptcha" data-sitekey="<?= esc((string) ($_ENV['RECAPTCHA_SITE_KEY'] ?? '')) ?>" data-theme="light"></div>
        </div>
        <?php endif; ?>

        <button type="submit" class="btn-primary">Ingresar</button>
      </form>

      <div class="auth-links">
        <a href="<?= url('/register') ?>">Crear cuenta</a>
        <a href="<?= url('/forgot-password') ?>">¿Olvidó su contraseña?</a>
      </div>

      <p class="auth-note">El registro puede estar restringido. Si necesitas acceso editorial, contacta al equipo.</p>
    </div>
  </div>
</div>

<?php if ($mostrarRecaptcha): ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Iniciar sesión — AlphaLatam',
    'metaDescription' => 'Acceso a tu cuenta de AlphaLatam.',
]);
