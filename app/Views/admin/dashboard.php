<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
  .admin-panel {
    max-width: 600px;
    margin: 50px auto;
    margin-top: 150px;
    padding: 30px;
    background-color: #f9f9f9;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    text-align: center;
    font-family: 'Roboto', sans-serif;
  }

  .admin-panel h1 {
    margin-bottom: 20px;
    color: #333;
  }

  .admin-panel p {
    font-size: 16px;
    margin-bottom: 30px;
    color: #555;
  }

  .admin-panel a {
    display: inline-block;
    margin: 10px;
    padding: 12px 20px;
    text-decoration: none;
    color: #fff;
    border-radius: 8px;
    font-size: 16px;
    transition: background-color 0.3s ease;
  }

  .admin-panel a[href*="Agregar"] {
    background-color: #007bff;
  }

  .admin-panel a[href*="Agregar"]:hover {
    background-color: #0069d9;
  }

  .admin-panel a[href*="logout"] {
    background-color: #dc3545;
  }

  .admin-panel a[href*="logout"]:hover {
    background-color: #c82333;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="admin-panel">
  <h1>Panel Administrador</h1>
  <p>Bienvenido, <?= esc(session('nombre')) ?></p>
  <a href="/vistaAgregarVendedor">Agregar vendedor</a>
  <a href="/logout">Cerrar sesión</a>
</div>
<?= $this->endSection() ?>