<h2>Editar Producto</h2>

<form action="<?= base_url('vendedor/producto/actualizar/' . $producto['id_producto']) ?>" method="post"
  enctype="multipart/form-data">
  <label>Nombre:</label>
  <input type="text" name="nombre" value="<?= esc($producto['nombre']) ?>"><br>

  <label>Precio:</label>
  <input type="number" step="0.01" name="precio" value="<?= esc($producto['precio']) ?>"><br>

  <label>Stock:</label>
  <input type="number" name="stock" value="<?= esc($producto['stock']) ?>"><br>

  <label>Imagen:</label>
  <input type="file" name="imagen"><br>
  <?php if (!empty($producto['imagen'])): ?>
    <img src="<?= base_url('uploads/productos/' . $producto['imagen']) ?>" width="100">
  <?php endif; ?>

  <button type="submit">Actualizar Producto</button>
</form>