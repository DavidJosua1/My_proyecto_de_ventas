<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
  .create-vendedor-container {
    max-width: 500px;
    margin: 50px auto;
    margin-top: 150px;
    padding: 30px;
    background-color: #f9f9f9;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    font-family: 'Roboto', sans-serif;
  }

  .create-vendedor-container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
  }

  .create-vendedor-container form label {
    font-weight: bold;
    margin-bottom: 5px;
    display: block;
    color: #555;
  }

  .create-vendedor-container form input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    box-sizing: border-box;
    font-size: 16px;
  }

  .create-vendedor-container form button {
    width: 100%;
    padding: 12px;
    background-color: #007bff;
    color: white;
    font-size: 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .create-vendedor-container form button:hover {
    background-color: #0069d9;
  }

  .flash-message {
    text-align: center;
    margin-bottom: 15px;
    font-weight: bold;
  }

  .flash-message.success {
    color: green;
  }

  .flash-message.error {
    color: red;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="create-vendedor-container">

  <h2>Crear Vendedor</h2>

  <!-- Mensajes flash -->
  <?php if (session()->getFlashdata('success')): ?>
    <p class="flash-message success"><?= session()->getFlashdata('success') ?></p>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <p class="flash-message error"><?= session()->getFlashdata('error') ?></p>
  <?php endif; ?>

  <!-- Formulario -->
  <form method="post" action="/guardarVendedor">
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" placeholder="Nombre completo" required>

    <label for="usuario">Usuario:</label>
    <input type="text" id="usuario" name="usuario" placeholder="Nombre de usuario" required>

    <label for="password">Contraseña:</label>
    <input type="password" id="password" name="password" placeholder="Contraseña" required>

    <button type="submit">Crear Vendedor</button>
  </form>
</div>
<?= $this->endSection() ?>