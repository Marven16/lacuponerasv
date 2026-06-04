<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
<h3>Historial de compras / Facturas</h3>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr><th>Fecha</th><th>Empresa</th><th>Oferta</th><th>Precio</th><th>Código cupón</th></tr>
</thead>
<tbody>
<?php foreach($compras as $c): ?>
<tr>
<td><?= $c['fecha_compra'] ?></td>
<td><?= $c['empresa'] ?></td>
<td><?= $c['titulo'] ?></td>
<td>$<?= $c['precio_oferta'] ?></td>
<td><strong><?= $c['codigo_cupon'] ?></strong></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<a href="index.php?controller=cliente&action=dashboard">Volver</a>
</div>
