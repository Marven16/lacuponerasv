<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
<h3>Crear Administrador</h3>
<?php if(!empty($mensaje)): ?><div class="alert alert-success"><?= $mensaje ?></div><?php endif; ?>
<form method="POST" class="card card-body shadow col-md-6">
<input class="form-control mb-3" name="usuario" placeholder="Usuario" required>
<input class="form-control mb-3" type="email" name="correo" placeholder="Correo" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Contraseña" required>
<button class="btn btn-success">Crear</button>
</form>
<a href="index.php?controller=admin&action=dashboard">Volver</a>
</div>
