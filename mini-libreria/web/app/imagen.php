<?php
require 'db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { http_response_code(404); exit; }

$stmt = $pdo->prepare("SELECT portada FROM libros WHERE id = :id");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();
if (!$row || $row['portada'] === null) { http_response_code(404); exit; }

$bin = $row['portada'];


if (is_resource($bin)) {
  $bin = stream_get_contents($bin);
}


if (is_string($bin) && strncmp($bin, "\\x", 2) === 0) {
  $bin = hex2bin(substr($bin, 2));
}


if (!is_string($bin)) {
  http_response_code(500);
  echo "No se pudo leer la imagen.";
  exit;
}


$mime = 'image/jpeg';
if (function_exists('finfo_open')) {
  $fi = finfo_open(FILEINFO_MIME_TYPE);
  if ($fi !== false) {
    $detected = finfo_buffer($fi, $bin);
    if (is_string($detected) && $detected !== '') {
      $mime = $detected;
    }
    finfo_close($fi);
  }
}

header("Content-Type: $mime");
header("Content-Length: " . strlen($bin));
echo $bin;
