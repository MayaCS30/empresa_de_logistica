<h2>PAQUETES</h2>
<p><a class="btn" href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/packages/create">Nuevo</a></p>
<table class="table">
  <thead><tr><th>ID</th><th>Código</th><th>Descripción</th><th>Peso (kg)</th><th>Dimensiones</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach ($items as $p): ?>
    <tr>
      <td><?= $p['id'] ?></td>
      <td><?= htmlspecialchars($p['code']) ?></td>
      <td><?= htmlspecialchars($p['description']) ?></td>
      <td><?= htmlspecialchars($p['weight_kg']) ?></td>
      <td><?= htmlspecialchars($p['dimensions']) ?></td>
      <td>
        <a class="btn-edit" href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/packages/edit?id=<?= $p['id'] ?>">Editar</a>
        <form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/packages/delete" style="display:inline">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button class="btn-delete" onclick="return confirm('Delete?')">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
