<?php
require_once '../app/config/database.php';

class Compra {
    public static function comprar($id_cliente, $id_oferta, $vencimiento) {
        $db = Database::connect();

        if (strtotime($vencimiento . "-01") <= strtotime(date("Y-m-01"))) {
            return "La tarjeta está vencida.";
        }

        $sql = $db->prepare("SELECT COUNT(*) AS total FROM compras WHERE id_cliente=? AND id_oferta=?");
        $sql->execute([$id_cliente, $id_oferta]);
        $total = $sql->fetch(PDO::FETCH_ASSOC)['total'];

        if ($total >= 5) {
            return "Solo puede comprar máximo 5 cupones de la misma oferta.";
        }

        $codigo = strtoupper(uniqid("CUP-"));

        $sql2 = $db->prepare("INSERT INTO compras(id_cliente,id_oferta,codigo_cupon,fecha_compra) VALUES(?,?,?,NOW())");
        $sql2->execute([$id_cliente, $id_oferta, $codigo]);

        return $codigo;
    }

    public static function historial($id_cliente) {
        $db = Database::connect();
        $sql = $db->prepare("SELECT c.*, o.titulo, o.precio_oferta, e.nombre AS empresa
        FROM compras c
        INNER JOIN ofertas o ON c.id_oferta=o.id
        INNER JOIN empresas e ON o.id_empresa=e.id
        WHERE c.id_cliente=?
        ORDER BY c.id DESC");

        $sql->execute([$id_cliente]);
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
