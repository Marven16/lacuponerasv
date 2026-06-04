<?php 
require_once __DIR__ . '/../layouts/header.php';
?>

<main class="py-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">Cupones Disponibles</h1>
        <p class="text-muted">Encuentra las mejores ofertas de tus marcas favoritas en El Salvador.</p>
    </div>

    <div class="row g-4">
        <?php if (!empty($cupones)): ?>
            <?php foreach ($cupones as $oferta): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 coupon-card rounded-3">
                        <!-- Badge de Descuento -->
                        <?php 
                            $descuento = round((($oferta['precio_regular'] - $oferta['precio_oferta']) / $oferta['precio_regular']) * 100);
                        ?>
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-danger fs-6">-<?php echo $descuento; ?>%</span>
                        </div>

                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-3"><?php echo htmlspecialchars($oferta['titulo']); ?></h5>
                            <p class="card-text text-muted small mb-4">
                                <?php echo nl2br(htmlspecialchars(substr($oferta['descripcion'], 0, 100))) . '...'; ?>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <small class="text-decoration-line-through text-muted">$<?php echo number_format($oferta['precio_regular'], 2); ?></small>
                                    <div class="h3 fw-bold text-success mb-0">$<?php echo number_format($oferta['precio_oferta'], 2); ?></div>
                                </div>
                                <div class="text-end">
                                    <small class="d-block text-muted mb-1">
                                        <i class="bi bi-calendar-event me-1"></i>Expira: <?php echo date('d/m/Y', strtotime($oferta['fecha_fin'])); ?>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white border-top-0 p-4 pt-0">
                            <a href="?controller=cliente&action=comprar&id=<?php echo $oferta['id']; ?>" class="btn btn-primary w-100 rounded-pill fw-bold">
                                Obtener Cupón
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-emoji-frown display-1 text-muted"></i>
                <p class="mt-3 fs-4 text-muted">Lo sentimos, no hay ofertas disponibles en este momento.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php 
require_once __DIR__ . '/../layouts/footer.php'; 
?>