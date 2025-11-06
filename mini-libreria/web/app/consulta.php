<?php
require '_layout.php';
require 'db.php';

$pag = max(1, (int)($_GET['p'] ?? 1));
$lim = 5;
$off = ($pag - 1) * $lim;

$total = (int)$pdo->query("SELECT COUNT(*) FROM libros")->fetchColumn();
$rows = $pdo->query("SELECT id, autor, titulo, fecha_publicacion FROM libros ORDER BY id DESC LIMIT $lim OFFSET $off")->fetchAll();

ob_start(); ?>
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="mb-0">Catálogo</h2>
    <a class="btn btn-primary" href="registro.php">+ Registrar</a>
  </div>

  <?php if (isset($_GET['ok'])): ?>
    <div class="alert alert-success">Libro guardado correctamente.</div>
  <?php endif; ?>

  <?php if (!$rows): ?>
    <div class="alert alert-info">No hay libros registrados.</div>
  <?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 g-3">
      <?php foreach ($rows as $r): ?>
        <div class="col">
          <div class="card h-100">
            <img class="card-img-top" src="imagen.php?id=<?= (int)$r['id'] ?>" alt="Portada">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($r['titulo']) ?></h5>
              <p class="card-text mb-1"><strong>Autor:</strong> <?= htmlspecialchars($r['autor']) ?></p>
              <p class="card-text"><strong>Publicado:</strong> <?= htmlspecialchars($r['fecha_publicacion']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php
      $pages = (int)ceil($total / $lim);
      if ($pages > 1):
    ?>
      <nav class="mt-4">
        <ul class="pagination">
          <?php for ($i=1; $i<=$pages; $i++): ?>
            <li class="page-item <?= $i===$pag ? 'active' : '' ?>">
              <a class="page-link" href="?p=<?= $i ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
<?php
layout('Consulta', ob_get_clean());
