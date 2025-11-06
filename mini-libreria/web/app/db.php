<?php
$host = getenv('APP_DB_HOST') ?: 'db';
$port = getenv('APP_DB_PORT') ?: '5432';
$name = getenv('APP_DB_NAME') ?: 'libreria_db';
$user = getenv('APP_DB_USER') ?: 'libreria_user';
$pass = getenv('APP_DB_PASS') ?: 'superseguro';

try {
  $dsn = "pgsql:host=$host;port=$port;dbname=$name";
  $pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (Exception $e) {
  http_response_code(500);
  echo "Error de conexión: " . htmlspecialchars($e->getMessage());
  exit;
}
