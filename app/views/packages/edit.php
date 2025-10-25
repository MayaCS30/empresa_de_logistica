<h2>Editar Paquete</h2>
<?php if (!empty($error)): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/packages/update">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
  <label>Código</label><input name="code" value="<?= htmlspecialchars($item['code'] ?? '') ?>" required>
  <label>Descripción</label><textarea name="description"><?= htmlspecialchars($item['description'] ?? '') ?></textarea>
  <label>Peso (kg)</label><input type="number" step="0.01" name="weight_kg" value="<?= htmlspecialchars($item['weight_kg'] ?? '') ?>">
  <label>Dimensiones</label><input name="dimensions" value="<?= htmlspecialchars($item['dimensions'] ?? '') ?>">
  <button>Actualizar</button>
</form>
