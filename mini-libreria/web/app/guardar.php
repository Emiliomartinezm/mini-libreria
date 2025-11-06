<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: registro.php');
  exit;
}

$autor = trim($_POST['autor'] ?? '');
$titulo = trim($_POST['titulo'] ?? '');
$fecha = $_POST['fecha_publicacion'] ?? '';

if (!$autor || !$titulo || !$fecha || empty($_FILES['portada']['tmp_name'])) {
  die("Datos incompletos.");
}

$imgTmp = $_FILES['portada']['tmp_name'];
$mime = mime_content_type($imgTmp);
if (strpos($mime, 'image/') !== 0) {
  die("El archivo debe ser una imagen.");
}
$bin = file_get_contents($imgTmp);

$sql = "INSERT INTO libros (autor, titulo, fecha_publicacion, portada)
        VALUES (:autor, :titulo, :fecha, :portada)";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':autor', $autor);
$stmt->bindValue(':titulo', $titulo);
$stmt->bindValue(':fecha', $fecha);
$stmt->bindValue(':portada', $bin, PDO::PARAM_LOB);
$stmt->execute();

header('Location: consulta.php?ok=1');
