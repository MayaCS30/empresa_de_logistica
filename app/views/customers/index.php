<h2>CLIENTES</h2>
<p><a class="btn" href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/customers/create">Nuevo</a></p>
<table class="table">
  <thead><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Telefono</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach ($items as $c): ?>
    <tr>
      <td><?= $c['id'] ?></td>
      <td><?= htmlspecialchars($c['name']) ?></td>
      <td><?= htmlspecialchars($c['email']) ?></td>
      <td><?= htmlspecialchars($c['phone']) ?></td>
      <td>
        <a class="btn-edit" href="<?= rtrim($_ENV['BASE_URL'],'/') ?>/customers/edit?id=<?= $c['id'] ?>">Editar</a>
        <form method="post" action="<?= rtrim($_ENV['BASE_URL'],'/') ?>/customers/delete" style="display:inline">
          <input type="hidden" name="id" value="<?= $c['id'] ?>">
          <button class="btn-delete" onclick="return confirm('Delete?')">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
