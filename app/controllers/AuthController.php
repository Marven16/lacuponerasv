<?php
require_once '../app/models/User.php';
require_once '../app/models/Cliente.php';
require_once '../app/models/Empresa.php';

class AuthController {
    public function login() {
        $mensaje = "";

        if ($_POST) {
            $user = User::login($_POST['usuario'], $_POST['password']);

            if ($user) {
                if ($user['rol'] == 'admin') {
                    header("Location: index.php?controller=admin&action=dashboard");
                } elseif ($user['rol'] == 'empresa') {
                    header("Location: index.php?controller=empresa&action=dashboard");
                } else {
                    header("Location: index.php?controller=cliente&action=dashboard");
                }
                exit;
            } else {
                $mensaje = "Usuario o contraseña incorrectos.";
            }
        }

        require '../app/views/auth/login.php';
    }

    public function registroCliente() {
        $mensaje = "";
        if ($_POST) {
            $resultado = Cliente::registrar($_POST);
            $mensaje = $resultado === true ? "Cliente registrado correctamente. Ya puede iniciar sesión." : $resultado;
        }
        require '../app/views/auth/registro_cliente.php';
    }

    public function registroEmpresa() {
        $mensaje = "";
        if ($_POST) {
            $resultado = Empresa::registrar($_POST);
            $mensaje = $resultado === true ? "Empresa registrada. Pendiente de aprobación por administrador." : $resultado;
        }
        require '../app/views/auth/registro_empresa.php';
    }

    public function recuperar() {
        $mensaje = "";
        if ($_POST) {
            if ($_POST['password'] != $_POST['confirmar']) {
                $mensaje = "Las contraseñas no coinciden.";
            } else {
                User::recuperar($_POST['correo'], $_POST['password']);
                $mensaje = "Contraseña actualizada si el correo existe.";
            }
        }
        require '../app/views/auth/recuperar.php';
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
    }
}
?>
