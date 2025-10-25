<h2>Nuevo Paquete</h2>
<?php if (!empty($error)): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/packages/store">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
  <label>Código</label><input name="code" required>
  <label>Descripción</label><textarea name="description"></textarea>
  <label>Peso (kg)</label><input type="number" step="0.01" name="weight_kg">
  <label>Dimensiones</label><input name="dimensions" placeholder="e.g. 30x20x10 cm">
  <button>Guardar</button>
</form>
