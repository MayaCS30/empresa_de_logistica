<div class="auth-wrapper">
  <div class="auth-card">
    <h1>Recuperar contraseña</h1>

    <?php if (!empty($ok)): ?>
      <div class="alert success"><?= htmlspecialchars($ok) ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

      <label>Correo Electrónico</label>
      <input type="email" name="email" required>

      <button type="submit">Enviar instrucciones</button>
    </form>

    <div class="auth-links">
      <a href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/login">Volver a login</a>
      <a href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/register">Crear cuenta</a>
    </div>
  </div>
</div>
