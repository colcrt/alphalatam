<?php
declare(strict_types=1);

ob_start();
?>

<div class="wrap auth-wrap">
  <div class="auth-card">
    <div class="auth-head">
      <span class="kicker">Acceso</span>
      <h1>Recuperar contraseña</h1>
      <p>Ingresa tu correo y te enviaremos las instrucciones para restablecerla.</p>
    </div>

    <div class="auth-body">
      <form method="post" action="<?= url('/forgot-password') ?>" class="auth-form">
        <?= csrf_field() ?>

        <div class="field">
          <label for="email">Correo electrónico</label>
          <input type="email" id="email" name="email" value="<?= esc((string) old('email')) ?>" required autofocus autocomplete="email">
        </div>

        <button type="submit" class="btn-primary">Enviar instrucciones</button>
      </form>

      <div class="auth-links">
        <a href="<?= url('/login') ?>">Volver al inicio de sesión</a>
      </div>

      <p class="auth-note">Si el correo está registrado, recibirás un enlace de recuperación. Revisa también la carpeta de spam.</p>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();

\App\Core\View::renderLayout('public', $content, [
    'pageTitle' => 'Recuperar contraseña — AlphaLatam',
    'metaDescription' => 'Recupera el acceso a tu cuenta de AlphaLatam.',
]);
