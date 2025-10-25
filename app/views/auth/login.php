<div class="auth-wrapper">
  <div class="auth-card">
    <h1>Login</h1>

    <?php if (!empty($error)): ?>
      <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

      <label>Correo Electrónico</label>
      <input type="email" name="email" required>

      <label>Contraseña</label>
      <input type="password" name="password" required>

      <button type="submit">Ingresar</button>
    </form>

    <div class="auth-links">
      <a href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/forgot">¿Olvidaste tu contraseña?</a>
      <a href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/register">Crear cuenta</a>
    </div>
  </div>
</div>
