<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
<h3>Crear Oferta</h3>
<?php if(!empty($mensaje)): ?><div class="alert alert-success"><?= $mensaje ?></div><?php endif; ?>
<form method="POST" class="card card-body shadow">
<input class="form-control mb-3" name="titulo" placeholder="Título de oferta" required>
<input class="form-control mb-3" type="number" step="0.01" name="precio_regular" placeholder="Precio regular" required>
<input class="form-control mb-3" type="number" step="0.01" name="precio_oferta" placeholder="Precio oferta" required>
<label>Fecha inicio</label>
<input class="form-control mb-3" type="date" name="fecha_inicio" required>
<label>Fecha fin</label>
<input class="form-control mb-3" type="date" name="fecha_fin" required>
<label>Fecha límite canje</label>
<input class="form-control mb-3" type="date" name="fecha_limite_canje" required>
<input class="form-control mb-3" type="number" name="cantidad_cupones" placeholder="Cantidad de cupones opcional">
<textarea class="form-control mb-3" name="descripcion" placeholder="Descripción" required></textarea>
<select class="form-control mb-3" name="estado">
<option value="disponible">Disponible</option>
<option value="no disponible">No disponible</option>
</select>
<button class="btn btn-success">Guardar</button>
</form>
<a href="index.php?controller=empresa&action=dashboard">Volver</a>
</div>
