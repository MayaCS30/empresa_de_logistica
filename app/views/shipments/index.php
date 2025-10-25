<h2>ENVÍOS</h2>
<p><a class="btn" href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/shipments/create">Nuevo</a></p>
<table class="table">
  <thead>
    <tr>
      <th>ID</th><th>Cliente</th><th>Conductor</th><th>Vehículo</th><th>Paquete</th>
      <th>Fecha de envío</th><th>Fecha de entrega</th><th>Estado</th><th>Acciones</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($items as $s): ?>
    <tr>
      <td><?= $s['id'] ?></td>
      <td><?= htmlspecialchars($s['customer_name']) ?></td>
      <td><?= htmlspecialchars($s['driver_name']) ?></td>
      <td><?= htmlspecialchars($s['vehicle_plate']) ?></td>
      <td><?= htmlspecialchars($s['package_code']) ?></td>
      <td><?= htmlspecialchars($s['ship_date']) ?></td>
      <td><?= htmlspecialchars($s['delivery_date']) ?></td>
      <td><?= htmlspecialchars($s['status']) ?></td>
      <td>
        <a class="btn-edit" href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/shipments/edit?id=<?= $s['id'] ?>">Editar</a>
        <form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/shipments/delete" style="display:inline">
          <input type="hidden" name="id" value="<?= $s['id'] ?>">
          <button class="btn-delete" onclick="return confirm('Delete?')">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
