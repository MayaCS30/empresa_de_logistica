<h2>Nuevo Cliente</h2>
<?php if (!empty($error)): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/customers/store">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
  <label>Nombre</label><input name="name" required>
  <label>Correo electrónico</label><input type="email" name="email">
  <label>Telefono</label><input name="phone">
  <button>Guardar</button>
</form>
