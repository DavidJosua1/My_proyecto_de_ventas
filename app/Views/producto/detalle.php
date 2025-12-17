<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
  .product-detail-box {
    display: flex;
    justify-content: center;
    padding-top: 50px;
  }

  .product-box {
    padding: 20px;
    background-color: #98E2C6;
    display: flex;
    flex-direction: column;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="product-detail-box">
  <div class="product-box">
    <h2><?= esc($producto['nombre']) ?></h2>
    <img src="<?= base_url('img/productos/' . $producto['imagen']) ?>" alt="<?= esc($producto['nombre']) ?>">
    <p><?= esc($producto['descripcion']) ?></p>
    <p>Precio: $<?= esc($producto['precio']) ?></p>
    <p>Stock: <?= esc($producto['stock']) ?></p>
    <p>Publicado por: <?= esc($producto['author']) ?></p>
  </div>
</div>
<?= $this->endSection() ?>