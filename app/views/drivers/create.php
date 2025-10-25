<h2>Nuevo Conductor</h2>
<?php if (!empty($error)): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/drivers/store">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
  <label>Nombre</label><input name="name" required>
  <label>Número de licencia</label><input name="license_number" required>
  <label>Telefono</label><input name="phone">
  <button> Guardar </button>
</form>
