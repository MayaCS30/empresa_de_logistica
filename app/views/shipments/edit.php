<h2>Editar Envío</h2>
<?php if (!empty($error)): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/shipments/update">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">

  <label>Cliente</label>
  <select name="customer_id" required>
    <?php foreach ($customers as $c): ?>
      <option value="<?= $c['id'] ?>" <?= ($item['customer_id']==$c['id']?'selected':'') ?>>
        <?= htmlspecialchars($c['name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Conductor</label>
  <select name="driver_id" required>
    <?php foreach ($drivers as $d): ?>
      <option value="<?= $d['id'] ?>" <?= ($item['driver_id']==$d['id']?'selected':'') ?>>
        <?= htmlspecialchars($d['name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Vehículo</label>
  <select name="vehicle_id" required>
    <?php foreach ($vehicles as $v): ?>
      <option value="<?= $v['id'] ?>" <?= ($item['vehicle_id']==$v['id']?'selected':'') ?>>
        <?= htmlspecialchars($v['plate']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Paquete</label>
  <select name="package_id" required>
    <?php foreach ($packages as $p): ?>
      <option value="<?= $p['id'] ?>" <?= ($item['package_id']==$p['id']?'selected':'') ?>>
        <?= htmlspecialchars($p['code']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Fecha de envío</label><input type="date" name="ship_date" value="<?= htmlspecialchars($item['ship_date'] ?? '') ?>">
  <label>Fecha de entrega</label><input type="date" name="delivery_date" value="<?= htmlspecialchars($item['delivery_date'] ?? '') ?>">
  <label>Estado</label>
  <select name="status">
    <?php foreach (['pending','in_transit','delivered','cancelled'] as $st): ?>
      <option value="<?= $st ?>" <?= ($item['status']===$st?'selected':'') ?>><?= $st ?></option>
    <?php endforeach; ?>
  </select>
  <label>Notas</label><textarea name="notes"><?= htmlspecialchars($item['notes'] ?? '') ?></textarea>
  <button>Actualizar</button>
</form>
