<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f0f2f5;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .login-container {
        background-color: #ffffff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        width: 350px;
        text-align: center;
    }

    .login-container h2 {
        margin-bottom: 20px;
        color: #333333;
    }

    .login-container form {
        display: flex;
        flex-direction: column;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
        padding: 12px 15px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
    }

    .login-container button {
        padding: 12px;
        border: none;
        border-radius: 8px;
        background-color: #4CAF50;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .login-container button:hover {
        background-color: #45a049;
    }

    .login-container a {
        display: block;
        margin-top: 15px;
        text-decoration: none;
        color: #4CAF50;
        font-size: 14px;
        transition: color 0.3s ease;
    }

    .login-container a:hover {
        color: #388E3C;
    }

    .flash-success {
        color: green;
        margin-bottom: 10px;
        font-weight: bold;
    }

    .flash-error {
        color: red;
        margin-bottom: 10px;
        font-weight: bold;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="login-container">
    <h2>Iniciar sesión</h2>

    <?php if (session()->getFlashdata('success')): ?>
        <p class="flash-success"><?= session()->getFlashdata('success') ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <p class="flash-error"><?= session()->getFlashdata('error') ?></p>
    <?php endif; ?>

    <form method="post" action="/login">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>

    <a href="/crearCuenta">Crear Nueva Cuenta</a>
</div>
<?= $this->endSection() ?>