<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
<h3>Panel Empresa</h3>
<a class="btn btn-success mb-3" href="index.php?controller=empresa&action=crearOferta">Crear oferta</a>
<a class="btn btn-danger mb-3" href="index.php?controller=auth&action=logout">Salir</a>
<table class="table table-bordered table-striped">
<thead class="table-dark"><tr><th>Título</th><th>Precio oferta</th><th>Inicio</th><th>Fin</th><th>Estado</th></tr></thead>
<tbody>
<?php foreach($ofertas as $o): ?>
<tr>
<td><?= $o['titulo'] ?></td>
<td>$<?= $o['precio_oferta'] ?></td>
<td><?= $o['fecha_inicio'] ?></td>
<td><?= $o['fecha_fin'] ?></td>
<td><?= $o['estado'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
