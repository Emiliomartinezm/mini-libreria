<?php
require '_layout.php';
ob_start(); ?>
  <div class="p-5 mb-4 bg-light rounded-3">
    <div class="container py-5">
      <h1 class="display-5 fw-bold">Bienvenido a la Mini Librería</h1>
      <p class="col-md-8 fs-5">
        Registra nuevos libros y consulta el catálogo.
      </p>
      <a class="btn btn-primary btn-lg" href="registro.php">Registrar libro</a>
      <a class="btn btn-outline-secondary btn-lg ms-2" href="consulta.php">Ver catálogo</a>
    </div>
  </div>
<?php
layout('Inicio', ob_get_clean());
