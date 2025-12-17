<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
  body {
    font-family: 'Roboto', sans-serif;
    background-color: #f0f2f5;
    margin: 0;
    padding: 0;
  }

  .cart-container {
    width: 90%;
    max-width: 900px;
    margin: 40px auto;
    margin-top: 150px;
    background-color: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
  }

  th,
  td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
  }

  th {
    background-color: #98E2C6;
    color: #333;
  }

  td {
    background-color: #f9f9f9;
  }

  .acciones a {
    color: #dc3545;
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease;
  }

  .acciones a:hover {
    color: #a71d2a;
  }

  .total {
    text-align: right;
    font-weight: bold;
    font-size: 18px;
    margin-bottom: 20px;
  }

  .btn {
    display: inline-block;
    padding: 12px 25px;
    background: #28a745;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 16px;
    transition: background-color 0.3s ease;
  }

  .btn:hover {
    background-color: #218838;
  }

  .flash-success,
  .flash-error {
    text-align: center;
    font-weight: bold;
    margin-bottom: 20px;
    padding: 10px;
    border-radius: 8px;
  }

  .flash-success {
    background-color: #d4edda;
    color: #155724;
  }

  .flash-error {
    background-color: #f8d7da;
    color: #721c24;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="cart-container">

  <h2>🛒 Mi Carrito</h2>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="flash-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="flash-error"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>

  <?php if (empty($cart)): ?>
    <p style="text-align:center;">El carrito está vacío.</p>
  <?php else: ?>
    <table>
      <tr>
        <th>Producto</th>
        <th>Precio</th>
        <th>Cantidad</th>
        <th>Subtotal</th>
        <th>Acción</th>
      </tr>

      <?php
      $total = 0;
      foreach ($cart as $item):
        $subtotal = $item['precio'] * $item['cantidad'];
        $total += $subtotal;
        ?>
        <tr>
          <td><?= esc($item['nombre']) ?></td>
          <td>S/ <?= number_format($item['precio'], 2) ?></td>
          <td><?= $item['cantidad'] ?></td>
          <td>S/ <?= number_format($subtotal, 2) ?></td>
          <td class="acciones">
            <a href="<?= base_url('eliminarProducto/' . $item['id_producto']) ?>">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>

    <p class="total">Total: S/ <?= number_format($total, 2) ?></p>

    <div style="text-align:center;">
      <a href="<?= base_url('finalizarCompra') ?>" class="btn">Finalizar Compra</a>
    </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>