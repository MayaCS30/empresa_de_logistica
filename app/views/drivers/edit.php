<h2>Editar Conductor</h2>
<?php if (!empty($error)): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/drivers/update">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
  <label>Nombre</label><input name="name" value="<?= htmlspecialchars($item['name'] ?? '') ?>" required>
  <label>Número de licencia</label><input name="license_number" value="<?= htmlspecialchars($item['license_number'] ?? '') ?>" required>
  <label>Telefono</label><input name="phone" value="<?= htmlspecialchars($item['phone'] ?? '') ?>">
  <button>Actualizar</button>
</form>
