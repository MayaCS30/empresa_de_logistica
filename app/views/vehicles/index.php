<h2>VEHÍCULOS</h2>
<p><a class="btn" href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/vehicles/create">Nuevo</a></p>
<table class="table">
  <thead><tr><th>ID</th><th>Placa</th><th>Marca</th><th>Modelo</th><th>Año</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach ($items as $v): ?>
    <tr>
      <td><?= $v['id'] ?></td>
      <td><?= htmlspecialchars($v['plate']) ?></td>
      <td><?= htmlspecialchars($v['brand']) ?></td>
      <td><?= htmlspecialchars($v['model']) ?></td>
      <td><?= htmlspecialchars($v['year']) ?></td>
      <td>
        <a class="btn-edit" href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/vehicles/edit?id=<?= $v['id'] ?>">Editar</a>
        <form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/vehicles/delete" style="display:inline">
          <input type="hidden" name="id" value="<?= $v['id'] ?>">
          <button class="btn-delete" onclick="return confirm('Delete?')">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
