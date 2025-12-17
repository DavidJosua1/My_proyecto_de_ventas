<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f0f2f5;
        margin: 0;
        padding: 0;
    }

    .confirmation-container {
        max-width: 600px;
        margin: 100px auto;
        background-color: #fff;
        padding: 40px 30px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    h1 {
        color: #28a745;
        margin-bottom: 20px;
        font-size: 28px;
    }

    p {
        font-size: 18px;
        color: #333;
        margin-bottom: 30px;
    }

    .btn {
        display: inline-block;
        margin: 10px 10px 0 10px;
        padding: 12px 25px;
        font-size: 16px;
        color: white;
        background-color: #007bff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.3s ease;
    }

    .btn:hover {
        background-color: #0056b3;
    }

    .btn-report {
        background-color: #28a745;
    }

    .btn-report:hover {
        background-color: #218838;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="confirmation-container">
    <h1>✅ ¡Compra realizada con éxito!</h1>
    <p>Gracias por tu compra 😊</p>

    <a href="/reporte/venta" class="btn btn-report">📄 Ver reporte</a>
    <a href="/" class="btn">🏠 Volver al inicio</a>
</div>
<?= $this->endSection() ?>
