<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
  body {
    font-family: 'Roboto', sans-serif;
    background-color: #f0f2f5;
  }

  .productos-container {
    max-width: 900px;
    margin: 50px auto;
    margin-top: 150px;
    padding: 20px;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
  }

  .btn-nuevo {
    display: inline-block;
    margin-bottom: 20px;
    padding: 10px 18px;
    background-color: #28a745;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    transition: background-color 0.3s ease;
  }

  .btn-nuevo:hover {
    background-color: #218838;
  }

  table {
    width: 100%;
    border-collapse: collapse;
  }

  th,
  td {
    padding: 12px;
    border: 1px solid #ccc;
    text-align: center;
  }

  th {
    background-color: #f4f4f4;
    font-weight: bold;
  }

  td img {
    border-radius: 8px;
  }

  .acciones a {
    margin: 0 5px;
    text-decoration: none;
    font-size: 18px;
  }

  .acciones a:hover {
    opacity: 0.7;
  }

  p {
    text-align: center;
    font-size: 16px;
    color: #555;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="productos-container">
  <h2>Mis productos</h2>

  <a href="<?= base_url('vendedor/producto/nuevo') ?>" class="btn-nuevo">➕ Nuevo producto</a>

  <?php if (empty($productos)): ?>
    <p>No tienes productos aún.</p>
  <?php else: ?>
    <table>
      <tr>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Imagen</th>
        <th>Acciones</th>
      </tr>

      <?php foreach ($productos as $p): ?>
        <tr>
          <td><?= esc($p['nombre']) ?></td>
          <td>S/ <?= number_format($p['precio'], 2) ?></td>
          <td><?= esc($p['stock']) ?></td>
          <td>
            <?php if (!empty($p['imagen'])): ?>
              <img src="<?= base_url('uploads/productos/' . $p['imagen']) ?>" width="80" alt="<?= esc($p['nombre']) ?>">
            <?php else: ?>
              Sin imagen
            <?php endif ?>
          </td>
          <td class="acciones">
            <a href="<?= base_url('vendedor/producto/editar/' . $p['id_producto']) ?>">✏️</a>
            <a href="<?= base_url('vendedor/producto/eliminar/' . $p['id_producto']) ?>"
              onclick="return confirm('¿Eliminar producto?')">🗑️</a>
          </td>
        </tr>
      <?php endforeach ?>
    </table>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>