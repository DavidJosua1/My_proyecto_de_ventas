<!DOCTYPE html>
<html>

<head>
  <style>
    body {
      font-family: Arial;
      font-size: 12px;
    }

    h2 {
      text-align: center;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th,
    td {
      border: 1px solid #000;
      padding: 5px;
      text-align: center;
    }

    th {
      background: #eee;
    }
  </style>
</head>

<body>

  <h2>REPORTE DE VENTA</h2>

  <p><strong>ID Venta:</strong> <?= $venta['id_venta'] ?></p>
  <p><strong>Fecha:</strong> <?= date('d/m/Y', strtotime($venta['fecha'])) ?>
  </p>
  <p><strong>Total:</strong> S/ <?= number_format($venta['total'], 2) ?></p>

  <table>
    <thead>
      <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($detalles as $d): ?>
        <tr>
          <td><?= $d['nombre'] ?></td>
          <td><?= $d['cantidad'] ?></td>
          <td>S/ <?= number_format($d['precio_unitario'], 2) ?></td>
          <td>S/ <?= number_format($d['subtotal'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</body>

</html>