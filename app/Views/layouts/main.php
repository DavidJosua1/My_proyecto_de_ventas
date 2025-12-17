<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'LimoShop' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Playwrite+NO:wght@100..400&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="<?= base_url('styles/principal.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('styles/general.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('styles/header.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('styles/product.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('styles/main.css') ?>">
  <?= $this->renderSection('styles') ?>
</head>

<body>
  <?= $this->renderSection('content') ?>
  <?= $this->include('partials/header') ?>

  <main>
    <?= $this->renderSection('content') ?>
  </main>

</body>

</html>