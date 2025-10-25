<h2>Editar Cliente</h2>
<?php if (!empty($error)): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/customers/update">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
  <label>Nombre</label><input name="name" value="<?= htmlspecialchars($item['name'] ?? '') ?>" required>
  <label>Correo electrónico</label><input type="email" name="email" value="<?= htmlspecialchars($item['email'] ?? '') ?>">
  <label>Telefono</label><input name="phone" value="<?= htmlspecialchars($item['phone'] ?? '') ?>">
  <button>Actualizar</button>
</form>
