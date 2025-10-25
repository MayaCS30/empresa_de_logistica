<?php
declare(strict_types=1);
session_start();

// Cargar .env simple (clave=valor por línea)
$env = __DIR__ . '/.env';
if (file_exists($env)) {
  foreach (file($env, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    if (strpos($line, '=') !== false) {
      [$k, $v] = array_map('trim', explode('=', $line, 2));
      $_ENV[$k] = $v;
      putenv("$k=$v");
    }
  }
}

// Valor por defecto si no hay BASE_URL
if (empty($_ENV['BASE_URL'])) {
  $_ENV['BASE_URL'] = 'http://localhost/envios_mc/public/';
}

// Autoload básico
spl_autoload_register(function($class){
  $paths = [
    __DIR__ . '/../core/' . $class . '.php',
    __DIR__ . '/../app/controllers/' . $class . '.php',
    __DIR__ . '/../app/models/' . $class . '.php',
  ];
  foreach ($paths as $p) { if (file_exists($p)) { require_once $p; return; } }
});

// Inicializa la DB si tienes Core\Database
if (file_exists(__DIR__ . '/../core/Database.php')) {
  require_once __DIR__ . '/../core/Database.php';
  if (class_exists('Database')) {
    Database::connect(); // si tu Database::connect no recibe params, está bien; si los recibe, ajusta aquí
  }
}
