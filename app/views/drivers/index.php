<h2>CONDUCTORES</h2>
<p><a class="btn" href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/drivers/create">Nuevo</a></p>
<table class="table">
  <thead><tr><th>ID</th><th>Nombre</th><th>licencia</th><th>Telefono</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach ($items as $d): ?>
    <tr>
      <td><?= $d['id'] ?></td>
      <td><?= htmlspecialchars($d['name']) ?></td>
      <td><?= htmlspecialchars($d['license_number']) ?></td>
      <td><?= htmlspecialchars($d['phone']) ?></td>
      <td>
        <a class="btn-edit" class="btn-edit" href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/drivers/edit?id=<?= $d['id'] ?>">Editar</a>
        <form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/drivers/delete" style="display:inline">
          <input type="hidden" name="id" value="<?= $d['id'] ?>">
          <button class="btn-delete" class="btn-delete" onclick="return confirm('Delete?')">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
