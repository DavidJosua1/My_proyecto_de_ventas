<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
  .form-container {
    max-width: 500px;
    margin: 50px auto;
    padding: 30px;
    margin-top: 100px;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    font-family: 'Roboto', sans-serif;
  }

  .form-container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
  }

  .form-container label {
    display: block;
    margin-top: 15px;
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
  }

  .form-container input[type="text"],
  .form-container input[type="number"],
  .form-container input[type="file"],
  .form-container textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 14px;
    box-sizing: border-box;
  }

  .form-container textarea {
    min-height: 100px;
    resize: vertical;
  }

  .form-container button {
    display: block;
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background-color: #28a745;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .form-container button:hover {
    background-color: #218838;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="form-container">
  <h2>Agregar Nuevo Producto</h2>
  <form action="/vendedor/producto/guardar" method="post" enctype="multipart/form-data">
    <label for="nombre">Nombre</label>
    <input type="text" name="nombre" id="nombre" placeholder="Nombre" required>

    <label for="descripcion">Descripción</label>
    <textarea name="descripcion" id="descripcion" placeholder="Descripción del producto"></textarea>

    <label for="precio">Precio</label>
    <input type="number" step="0.01" name="precio" id="precio" placeholder="Precio" required>

    <label for="stock">Stock</label>
    <input type="number" name="stock" id="stock" placeholder="Stock" required>

    <label for="imagen">Imagen</label>
    <input type="file" name="imagen" id="imagen" required>

    <button type="submit">Guardar</button>
  </form>
</div>
<?= $this->endSection() ?>