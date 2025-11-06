<?php
require '_layout.php';
ob_start(); ?>
  <h2 class="mb-4">Registrar libro</h2>
  <form class="row g-3" action="guardar.php" method="post" enctype="multipart/form-data">
    <div class="col-md-6">
      <label class="form-label">Autor</label>
      <input name="autor" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Título</label>
      <input name="titulo" class="form-control" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Fecha de publicación</label>
      <input type="date" name="fecha_publicacion" class="form-control" required>
    </div>
    <div class="col-md-8">
      <label class="form-label">Imagen de portada (JPG/PNG)</label>
      <input type="file" name="portada" accept="image/*" class="form-control" required>
    </div>
    <div class="col-12">
      <button class="btn btn-primary">Guardar</button>
      <a class="btn btn-secondary" href="consulta.php">Ir a consulta</a>
    </div>
  </form>
<?php
layout('Registro', ob_get_clean());
