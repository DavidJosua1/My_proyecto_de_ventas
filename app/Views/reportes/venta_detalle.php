<h2>🧾 Comprobante de Venta</h2>

<p><strong>Venta #:</strong> <?= $venta['id_venta'] ?></p>
<p><strong>Cliente:</strong> <?= esc($venta['cliente']) ?></p>
<p><strong>Fecha:</strong> <?= $venta['fecha'] ?></p>

<table border="1" cellpadding="5">
  <tr>
    <th>Producto</th>
    <th>Cantidad</th>
    <th>Precio</th>
    <th>Subtotal</th>
  </tr>

  <?php foreach ($detalles as $item): ?>
    <tr>
      <td><?= esc($item['producto']) ?></td>
      <td><?= $item['cantidad'] ?></td>
      <td>S/ <?= number_format($item['precio_unitario'], 2) ?></td>
      <td>S/ <?= number_format($item['subtotal'], 2) ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<h3>Total: S/ <?= number_format($venta['total'], 2) ?></h3>