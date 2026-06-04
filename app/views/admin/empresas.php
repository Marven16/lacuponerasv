<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
<h3>Empresas registradas</h3>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr><th>Empresa</th><th>NIT</th><th>Teléfono</th><th>Correo</th><th>Estado</th><th>Comisión</th><th>Acción</th></tr>
</thead>
<tbody>
<?php foreach($empresas as $e): ?>
<tr>
<td><?= $e['nombre'] ?></td>
<td><?= $e['nit'] ?></td>
<td><?= $e['telefono'] ?></td>
<td><?= $e['correo'] ?></td>
<td><?= $e['estado'] ?></td>
<td><?= $e['comision'] ?>%</td>
<td>
<?php if($e['estado']=='pendiente'): ?>
<form method="POST" action="index.php?controller=admin&action=aprobar">
<input type="hidden" name="id" value="<?= $e['id'] ?>">
<input class="form-control mb-2" type="number" step="0.01" name="comision" placeholder="% comisión" required>
<button class="btn btn-success btn-sm">Aprobar</button>
<a class="btn btn-danger btn-sm" href="index.php?controller=admin&action=rechazar&id=<?= $e['id'] ?>">Rechazar</a>
</form>
<?php else: ?>Sin acción<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<a href="index.php?controller=admin&action=dashboard">Volver</a>
</div>
