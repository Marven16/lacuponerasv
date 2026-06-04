<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
<h3>Reportes administrativos</h3>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr><th>Empresa</th><th>Cupones vendidos</th><th>Total ventas</th><th>Comisión</th><th>Ganancia La Cuponera</th></tr>
</thead>
<tbody>
<?php foreach($reportes as $r): ?>
<tr>
<td><?= $r['empresa'] ?></td>
<td><?= $r['cupones_vendidos'] ?></td>
<td>$<?= number_format($r['total_ventas'],2) ?></td>
<td><?= $r['comision'] ?>%</td>
<td>$<?= number_format($r['ganancia_cuponera'],2) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<a href="index.php?controller=admin&action=dashboard">Volver</a>
</div>
