<?php
declare(strict_types=1);

ob_start();
?>

<div class="wrap auth-wrap">
  <div class="auth-card">
    <div class="auth-head">
      <span class="kicker">Comunidad</span>
      <h1>Crear cuenta</h1>
      <p>Regístrate para comentar y recibir avisos de nuestras publicaciones.</p>
    </div>

    <div class="auth-body">
      <form method="post" action="<?= url('/register') ?>" class="auth-form">
        <?= csrf_field() ?>

        <div class="field">
          <label for="name">Nombre</label>
          <input type="text" id="name" name="name" value="<?= esc((string) old('name')) ?>" required autofocus autocomplete="name">
        </div>

        <div class="field">
          <label for="email">Correo electrónico</label>
          <input type="email" id="email" name="email" value="<?= esc((string) old('email')) ?>" required autocomplete="email">
        </div>

        <div class="field">
          <label for="password">Contraseña</label>
          <input type="password" id="password" name="password" required autocomplete="new-password">
        </div>

        <div class="field">
          <label for="password_confirmation">Confirmar contraseña</label>
          <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn-primary">Registrarme</button>
      </form>

      <div class="auth-links">
        <span>¿Ya tienes cuenta? <a href="<?= url('/login') ?>">Inicia sesión</a></span>
      </div>

      <p class="auth-note">Al registrarte aceptas nuestra <a href="<?= url('/legal/politica-privacidad') ?>">política de privacidad</a> y los <a href="<?= url('/legal/terminos-y-condiciones') ?>">términos y condiciones</a>.</p>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Crear cuenta — AlphaLatam',
    'metaDescription' => 'Crea una cuenta en AlphaLatam.',
]);
