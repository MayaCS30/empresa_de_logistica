<h2>Editar Vehículo</h2>
<?php if (!empty($error)): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/vehicles/update">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
  <label>Plate</label><input name="plate" value="<?= htmlspecialchars($item['plate'] ?? '') ?>" required>
  <label>Brand</label><input name="brand" value="<?= htmlspecialchars($item['brand'] ?? '') ?>">
  <label>Model</label><input name="model" value="<?= htmlspecialchars($item['model'] ?? '') ?>">
  <label>Year</label><input type="number" name="year" min="1900" max="2099" value="<?= htmlspecialchars($item['year'] ?? '') ?>">
  <button>Update</button>
</form>
