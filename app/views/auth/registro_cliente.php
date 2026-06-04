<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
<h3>Registro de Cliente</h3>
<?php if(!empty($mensaje)): ?><div class="alert alert-info"><?= $mensaje ?></div><?php endif; ?>
<form method="POST" class="card card-body shadow">
<input class="form-control mb-3" name="usuario" placeholder="Usuario" required>
<input class="form-control mb-3" type="email" name="correo" placeholder="Correo electrónico" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Contraseña" required>
<input class="form-control mb-3" name="nombres" placeholder="Nombres" required>
<input class="form-control mb-3" name="apellidos" placeholder="Apellidos" required>
<input class="form-control mb-3" name="dui" placeholder="DUI" required>
<label>Fecha de nacimiento</label>
<input class="form-control mb-3" type="date" name="fecha_nacimiento" required>
<button class="btn btn-success">Registrar</button>
</form>
<a href="index.php">Volver</a>
</div>
