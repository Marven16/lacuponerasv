<?php
require_once '../app/config/database.php';

class Cliente {
    public static function registrar($data) {
        if (!filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
            return "Correo inválido.";
        }

        $fecha = new DateTime($data['fecha_nacimiento']);
        $hoy = new DateTime();
        $edad = $hoy->diff($fecha)->y;

        if ($edad < 18) {
            return "El cliente debe ser mayor de 18 años.";
        }

        $db = Database::connect();

        try {
            $db->beginTransaction();

            $sql = $db->prepare("INSERT INTO usuarios(usuario, correo, password, rol) VALUES(?,?,?,'cliente')");
            $sql->execute([
                $data['usuario'],
                $data['correo'],
                password_hash($data['password'], PASSWORD_DEFAULT)
            ]);

            $id_usuario = $db->lastInsertId();

            $sql2 = $db->prepare("INSERT INTO clientes(id_usuario,nombres,apellidos,dui,fecha_nacimiento) VALUES(?,?,?,?,?)");
            $sql2->execute([
                $id_usuario,
                $data['nombres'],
                $data['apellidos'],
                $data['dui'],
                $data['fecha_nacimiento']
            ]);

            $db->commit();
            return true;

        } catch (Exception $e) {
            $db->rollBack();
            return "Error: usuario o correo ya existe.";
        }
    }

    public static function idPorUsuario($id_usuario) {
        $db = Database::connect();
        $sql = $db->prepare("SELECT id FROM clientes WHERE id_usuario=?");
        $sql->execute([$id_usuario]);
        $row = $sql->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['id'] : null;
    }
}
?>
