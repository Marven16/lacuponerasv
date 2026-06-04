<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
<h3>Registro de Empresa</h3>
<?php if(!empty($mensaje)): ?><div class="alert alert-info"><?= $mensaje ?></div><?php endif; ?>
<form method="POST" class="card card-body shadow">
<input class="form-control mb-3" name="nombre" placeholder="Nombre empresa" required>
<input class="form-control mb-3" name="nit" placeholder="NIT" required>
<input class="form-control mb-3" name="direccion" placeholder="Dirección" required>
<input class="form-control mb-3" name="telefono" placeholder="Teléfono" required>
<input class="form-control mb-3" type="email" name="correo" placeholder="Correo electrónico" required>
<input class="form-control mb-3" name="usuario" placeholder="Usuario" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Contraseña" required>
<button class="btn btn-success">Solicitar registro</button>
</form>
<a href="index.php">Volver</a>
</div>
