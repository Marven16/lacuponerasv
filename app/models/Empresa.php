<?php
require_once '../app/config/database.php';

class Empresa {
    public static function registrar($data) {
        if (!filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
            return "Correo inválido.";
        }

        $db = Database::connect();

        try {
            $db->beginTransaction();

            $sql = $db->prepare("INSERT INTO usuarios(usuario, correo, password, rol) VALUES(?,?,?,'empresa')");
            $sql->execute([
                $data['usuario'],
                $data['correo'],
                password_hash($data['password'], PASSWORD_DEFAULT)
            ]);

            $id_usuario = $db->lastInsertId();

            $sql2 = $db->prepare("INSERT INTO empresas(id_usuario,nombre,nit,direccion,telefono,correo,estado,comision) VALUES(?,?,?,?,?,?,'pendiente',0)");
            $sql2->execute([
                $id_usuario,
                $data['nombre'],
                $data['nit'],
                $data['direccion'],
                $data['telefono'],
                $data['correo']
            ]);

            $db->commit();
            return true;

        } catch (Exception $e) {
            $db->rollBack();
            return "Error: usuario o correo ya existe.";
        }
    }

    public static function todas() {
        $db = Database::connect();
        return $db->query("SELECT * FROM empresas ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function aprobar($id, $comision) {
        $db = Database::connect();
        $sql = $db->prepare("UPDATE empresas SET estado='aprobada', comision=? WHERE id=?");
        return $sql->execute([$comision, $id]);
    }

    public static function rechazar($id) {
        $db = Database::connect();
        $sql = $db->prepare("UPDATE empresas SET estado='rechazada' WHERE id=?");
        return $sql->execute([$id]);
    }

    public static function idPorUsuario($id_usuario) {
        $db = Database::connect();
        $sql = $db->prepare("SELECT id FROM empresas WHERE id_usuario=? AND estado='aprobada'");
        $sql->execute([$id_usuario]);
        $row = $sql->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['id'] : null;
    }
}
?>
