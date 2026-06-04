<?php
require_once '../app/models/Empresa.php';
require_once '../app/models/User.php';
require_once '../app/models/Reporte.php';

class AdminController {
    private function validar() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] != 'admin') {
            header("Location: index.php");
            exit;
        }
    }

    public function dashboard() {
        $this->validar();
        require '../app/views/admin/dashboard.php';
    }

    public function empresas() {
        $this->validar();
        $empresas = Empresa::todas();
        require '../app/views/admin/empresas.php';
    }

    public function aprobar() {
        $this->validar();
        Empresa::aprobar($_POST['id'], $_POST['comision']);
        header("Location: index.php?controller=admin&action=empresas");
    }

    public function rechazar() {
        $this->validar();
        Empresa::rechazar($_GET['id']);
        header("Location: index.php?controller=admin&action=empresas");
    }

    public function crearAdmin() {
        $this->validar();
        $mensaje = "";
        if ($_POST) {
            User::crearAdmin($_POST);
            $mensaje = "Administrador creado correctamente.";
        }
        require '../app/views/admin/crear_admin.php';
    }

    public function reportes() {
        $this->validar();
        $reportes = Reporte::ventasPorEmpresa();
        require '../app/views/admin/reportes.php';
    }
}
?>
