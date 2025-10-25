<?php $base = rtrim($_ENV['BASE_URL'] ?? 'http://localhost/envios_mc/public/', '/'); ?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title ?? 'MC Envios') ?></title>
<link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
<link rel="icon" type="image/x-icon" href="assets/enviado.ico">
</head>
<body>
<header class="topbar">
  <img src="<?= $base ?>/assets/enviado.ico" alt="logo" class="logo">
  <nav>
    <a href="<?= $base ?>/">Inicio</a>
    <a href="<?= $base ?>/customers">Clientes</a>
    <a href="<?= $base ?>/drivers">Conductores</a>
    <a href="<?= $base ?>/vehicles">Vehículos</a>
    <a href="<?= $base ?>/packages">Paquetes</a>
    <a href="<?= $base ?>/shipments">Envíos</a>
    <a href="<?= $base ?>/admin"><P>Panel</P></a>
    <?php if (!empty($_SESSION['user'])): ?>
      <a href="<?= $base ?>/logout">Cerra sesión (<?= htmlspecialchars($_SESSION['user']['name']) ?>)</a>
    <?php else: ?>
      <a href="<?= $base ?>/login">Iniciar sesión</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
