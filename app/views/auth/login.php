<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">
<div class="card col-md-5 mx-auto shadow">
<div class="card-header bg-primary text-white">Login - La Cuponera SV</div>
<div class="card-body">
<?php if(!empty($mensaje)): ?><div class="alert alert-danger"><?= $mensaje ?></div><?php endif; ?>
<form method="POST">
<input class="form-control mb-3" name="usuario" placeholder="Usuario" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Contraseña" required>
<button class="btn btn-primary w-100">Ingresar</button>
</form>
<hr>
<a href="index.php?controller=auth&action=registroCliente">Registro cliente</a><br>
<a href="index.php?controller=auth&action=registroEmpresa">Registro empresa</a><br>
<a href="index.php?controller=auth&action=recuperar">Recuperar contraseña</a><br>
<a href="index.php?controller=cliente&action=dashboard">Ver cupones sin iniciar sesión</a>
</div>
</div>
</div>
