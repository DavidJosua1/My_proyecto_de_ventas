<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
  .register-container {
    max-width: 500px;
    margin: 50px auto;
    margin-top: 100px;
    padding: 30px;
    background-color: #f9f9f9;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    font-family: 'Roboto', sans-serif;
  }

  .register-container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
  }

  .register-container form label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
  }

  .register-container form input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 16px;
    box-sizing: border-box;
  }

  .register-container form button {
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

  .register-container form button:hover {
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

  .login-link {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #007bff;
    text-decoration: none;
  }

  .login-link:hover {
    text-decoration: underline;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="register-container">

  <h2>Crear cuenta de cliente</h2>

  <!-- Mensajes flash -->
  <?php if (session()->getFlashdata('success')): ?>
    <p class="flash-message success"><?= session()->getFlashdata('success') ?></p>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <p class="flash-message error"><?= session()->getFlashdata('error') ?></p>
  <?php endif; ?>

  <!-- Formulario de registro -->
  <form method="post" action="/guardarCuenta">
    <label>Nombre completo:</label>
    <input type="text" name="nombre" placeholder="Nombre completo" required>

    <label>Correo electrónico:</label>
    <input type="text" name="correo" placeholder="Correo" required>

    <label>Teléfono:</label>
    <input type="text" name="telefono" placeholder="Teléfono (opcional)">

    <label>Dirección:</label>
    <input type="text" name="direccion" placeholder="Dirección (opcional)">

    <label>Usuario:</label>
    <input type="text" name="usuario" placeholder="Nombre de usuario" required>

    <label>Contraseña:</label>
    <input type="password" name="password" placeholder="Contraseña" required>

    <label>Confirmar contraseña:</label>
    <input type="password" name="password_confirm" placeholder="Confirmar contraseña" required>

    <button type="submit">Crear cuenta</button>
  </form>

  <a href="/login" class="login-link">¿Ya tienes cuenta? Inicia sesión aquí</a>

</div>
<?= $this->endSection() ?>