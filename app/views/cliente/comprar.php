<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
<h3>Comprar Cupón</h3>
<?php if(!empty($mensaje)): ?><div class="alert alert-danger"><?= $mensaje ?></div><?php endif; ?>
<div class="card card-body shadow col-md-6">
<h5><?= $oferta['titulo'] ?></h5>
<p>Empresa: <?= $oferta['empresa'] ?></p>
<p>Precio: $<?= $oferta['precio_oferta'] ?></p>
<form method="POST">
<input class="form-control mb-3" name="tarjeta" placeholder="Número de tarjeta" maxlength="16" required>
<label>Fecha vencimiento</label>
<input class="form-control mb-3" type="month" name="vencimiento" required>
<input class="form-control mb-3" name="cvv" placeholder="CVV" maxlength="4" required>
<button class="btn btn-success">Confirmar compra</button>
</form>
</div>
<a href="index.php?controller=cliente&action=dashboard">Volver</a>
</div>
