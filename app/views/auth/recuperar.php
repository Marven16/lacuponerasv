<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
<div class="card col-md-5 mx-auto shadow">
<div class="card-header bg-warning">Recuperar contraseña</div>
<div class="card-body">
<?php if(!empty($mensaje)): ?><div class="alert alert-info"><?= $mensaje ?></div><?php endif; ?>
<form method="POST">
<input class="form-control mb-3" type="email" name="correo" placeholder="Correo registrado" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Nueva contraseña" required>
<input class="form-control mb-3" type="password" name="confirmar" placeholder="Confirmar contraseña" required>
<button class="btn btn-warning w-100">Actualizar</button>
</form>
<a href="index.php">Volver</a>
</div>
</div>
</div>
