<?php
require_once '../app/config/database.php';

class Reporte {
    public static function ventasPorEmpresa() {
        $db = Database::connect();

        return $db->query("SELECT 
            e.nombre AS empresa,
            COUNT(c.id) AS cupones_vendidos,
            COALESCE(SUM(o.precio_oferta),0) AS total_ventas,
            e.comision,
            COALESCE(SUM(o.precio_oferta * e.comision / 100),0) AS ganancia_cuponera
        FROM empresas e
        LEFT JOIN ofertas o ON o.id_empresa=e.id
        LEFT JOIN compras c ON c.id_oferta=o.id
        GROUP BY e.id
        ORDER BY e.nombre")->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
