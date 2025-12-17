<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Playwrite+NO:wght@100..400&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('styles/principal.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('styles/general.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('styles/header.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('styles/product.css') ?>" />
</head>

<body>
  <?php if (!session('logged_in') || session('rol') !== 'Cliente') { ?>
    <header class="shop-header">
      <div class="marca-empresa">
        <a href="/"><img class="logo-picture" src="<?= base_url('img/logo.png') ?>" alt="" /></a>
        <div class="logo-name">LimoShop</div>
      </div>
      <div class="limoshop-search-container">
        <input class="limoshop-textbox-search" type="text" placeholder="Buscar en LimoShop" />
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
          class="search-icon">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
      </div>
      <div>
        <a href="/login"><button class="iniciar-sesion-button">Iniciar sesión</button></a>
      </div>
    </header>
  <?php } ?>

  <?php if (session('rol') === 'cliente') { ?>
    <header class="shop-header">
      <div class="marca-empresa">
        <img class="logo-picture" src="<?= base_url('img/logo.png') ?>" alt="" />
        <div class="logo-name">LimoShop</div>
      </div>
      <div class="limoshop-search-container">
        <input class="limoshop-textbox-search" type="text" placeholder="Buscar en LimoShop" />
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
          class="search-icon">
          <path stroke-linecap="round" stroke-linejoin="round"
            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
      </div>
      <div class="right-header-container">
        <div class="user-right-header">
          <a href="/indexProducto">
            <div class="carrito-icono">🛒</div>
          </a>
          <div>
            <p> <?= session('nombre') ?> </p>
          </div>
        </div>

        <a href="/logout"><button class="iniciar-sesion-button">Cerrar sesión</button></a>
      </div>
    </header>
  <?php } ?>

  <div class="hero-image-container">
    <div class="hero-image-text">Todo tipo de productos en LimoShop!</div>
    <img class="hero-image" src="<?= base_url('img/hero-image.jpg') ?>" alt="" />
  </div>

  <div class="product-title">
    <p>Productos</p>
  </div>

  <section class="grid-products">
    <?php foreach ($productos as $producto): ?>
      <div class="product-container">
        <img class="product-picture" src="<?= base_url('uploads/productos/' . $producto['imagen']) ?>"
          alt="<?= esc($producto['nombre']) ?>" />


        <a href="<?= base_url('producto/detalle/' . $producto['id_producto']) ?>">
          <p class="product-name"><?= $producto['nombre'] ?></p>
        </a>
        <div class="price-container">
          <p class="price-decimal">$</p>
          <p class="price"><?= number_format($producto['precio'], 2) ?></p>
          <p class="price-decimal">99</p>
        </div>
        <?php if (session('rol') === 'cliente') { ?>
          <a href="/agregarProducto/<?= $producto['id_producto'] ?>"><button class="add-to-cart-button">Add to
              cart</button></a>
        <?php } else { ?>
          <a href="/login"><button class="add-to-cart-button">Add to cart</button></a>
        <?php } ?>
      </div>
    <?php endforeach; ?>
  </section>
</body>

</html>