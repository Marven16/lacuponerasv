<?php
require_once '../app/config/database.php';

class User {
    public static function login($usuario, $password) {
        $db = Database::connect();
        $sql = $db->prepare("SELECT * FROM usuarios WHERE usuario=?");
        $sql->execute([$usuario]);
        $user = $sql->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            return $user;
        }
        return false;
    }

    public static function crearAdmin($data) {
        $db = Database::connect();
        $sql = $db->prepare("INSERT INTO usuarios(usuario, correo, password, rol) VALUES(?,?,?,'admin')");
        return $sql->execute([
            $data['usuario'],
            $data['correo'],
            password_hash($data['password'], PASSWORD_DEFAULT)
        ]);
    }

    public static function recuperar($correo, $password) {
        $db = Database::connect();
        $sql = $db->prepare("UPDATE usuarios SET password=? WHERE correo=?");
        return $sql->execute([password_hash($password, PASSWORD_DEFAULT), $correo]);
    }
}
?>
