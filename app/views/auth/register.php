<div class="auth-wrapper">
  <div class="auth-card">
    <h1>Crear cuenta</h1>

    <?php if (!empty($error)): ?>
      <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

      <label>Nombre</label>
      <input type="text" name="name" required>

      <label>Correo electrónico</label>
      <input type="email" name="email" required>

      <label>Contraseña</label>
      <input type="password" name="password" required>

      <button type="submit">Registrar</button>
    </form>

    <div class="auth-links">
      <a href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/login">¿Ya tienes cuenta? Inicia sesión</a>
    </div>
  </div>
</div>
