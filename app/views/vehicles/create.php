<h2>Nuevo Vehículo</h2>
<?php if (!empty($error)): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/vehicles/store">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
  <label>Placa</label><input name="plate" required>
  <label>Marca</label><input name="brand">
  <label>Modelo</label><input name="model">
  <label>Año</label><input type="number" name="year" min="1900" max="2099">
  <button>Guardar</button>
</form>
