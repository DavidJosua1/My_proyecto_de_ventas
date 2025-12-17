<?php if (!session('logged_in') || session('rol') !== 'Cliente') { ?>
  <header class="shop-header">
    <div class="marca-empresa">
      <a href="<?= base_url('/') ?>">
        <img class="logo-picture" src="<?= base_url('img/logo.png') ?>" alt="" />
      </a>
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

<?php if (session('rol') === 'vendedor') { ?>
  <header class="shop-header">
    <div class="marca-empresa">
      <a href="<?= base_url('/vendedor') ?>">
        <img class="logo-picture" src="<?= base_url('img/logo.png') ?>" alt="" />
      </a>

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

        <div>
          <p> <?= session('nombre') ?> </p>
        </div>
      </div>

      <a href="/logout"><button class="iniciar-sesion-button">Cerrar sesión</button></a>
    </div>
  </header>
<?php } ?>

<?php if (session('rol') === 'cliente') { ?>
  <header class="shop-header">
    <div class="marca-empresa">
      <a href="<?= base_url('/') ?>">
        <img class="logo-picture" src="<?= base_url('img/logo.png') ?>" alt="" />
      </a>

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

<?php if (session('rol') === 'admin') { ?>
  <header class="shop-header">
    <div class="marca-empresa">
      <a href="<?= base_url('/admin') ?>">
        <img class="logo-picture" src="<?= base_url('img/logo.png') ?>" alt="" />
      </a>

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

        <div>
          <p> <?= session('nombre') ?> </p>
        </div>
      </div>

      <a href="/logout"><button class="iniciar-sesion-button">Cerrar sesión</button></a>
    </div>
  </header>
<?php } ?>