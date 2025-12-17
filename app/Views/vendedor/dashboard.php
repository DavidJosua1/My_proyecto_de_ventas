<h2>Mis productos</h2>

<a href="/vendedor/producto/nuevo">➕ Nuevo producto</a>

<table border="1">
  <tr>
    <th>Nombre</th>
    <th>Precio</th>
    <th>Stock</th>
    <th>Acciones</th>
  </tr>

  <?php foreach ($productos as $p): ?>
    <tr>
      <td><?= esc($p['nombre']) ?></td>
      <td>S/ <?= $p['precio'] ?></td>
      <td><?= $p['stock'] ?></td>
      <img src="<?= base_url('uploads/productos/' . $producto['imagen']) ?>" width="120">
      <td>
        <a href="/vendedor/productos/editar/<?= $p['id_producto'] ?>">✏️</a>
        <a href="/vendedor/productos/eliminar/<?= $p['id_producto'] ?>">🗑️</a>
      </td>
    </tr>
  <?php endforeach ?>
</table>