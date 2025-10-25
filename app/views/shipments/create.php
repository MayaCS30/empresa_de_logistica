<h2>Nuevo Envío</h2>
<?php if (!empty($error)): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/shipments/store">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

  <label>Cliente</label>
  <select name="customer_id" required>
    <option value="">Selecionar</option>
    <?php foreach ($customers as $c): ?>
      <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Conductor</label>
  <select name="driver_id" required>
    <option value="">Selecionar</option>
    <?php foreach ($drivers as $d): ?>
      <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Vehículo</label>
  <select name="vehicle_id" required>
    <option value="">Selecionar</option>
    <?php foreach ($vehicles as $v): ?>
      <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['plate']) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Paquete</label>
  <select name="package_id" required>
    <option value="">Selecionar</option>
    <?php foreach ($packages as $p): ?>
      <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['code']) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Fecha de envío</label><input type="date" name="ship_date">
  <label>Fecha de entrega</label><input type="date" name="delivery_date">
  <label>Estado</label>
  <select name="status">
    <option value="pending">Pendiente</option>
    <option value="in_transit">En transito</option>
    <option value="delivered">Entregado</option>
    <option value="cancelled">Cancelado</option>
  </select>
  <label>Notas</label><textarea name="notes"></textarea>
  <button>Guardar</button>
</form>
