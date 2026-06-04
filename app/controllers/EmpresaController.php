<?php
require_once '../app/models/Empresa.php';
require_once '../app/models/Oferta.php';

class EmpresaController {
    private function validar() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] != 'empresa') {
            header("Location: index.php");
            exit;
        }
    }

    public function dashboard() {
        $this->validar();

        $id_empresa = Empresa::idPorUsuario($_SESSION['user']['id']);

        if (!$id_empresa) {
            $mensaje = "Su empresa aún está pendiente o fue rechazada. No puede publicar ofertas todavía.";
            require '../app/views/empresa/pendiente.php';
            return;
        }

        $ofertas = Oferta::porEmpresa($id_empresa);
        require '../app/views/empresa/dashboard.php';
    }

    public function crearOferta() {
        $this->validar();

        $id_empresa = Empresa::idPorUsuario($_SESSION['user']['id']);

        if (!$id_empresa) {
            $mensaje = "Su empresa aún no está aprobada.";
            require '../app/views/empresa/pendiente.php';
            return;
        }

        $mensaje = "";

        if ($_POST) {
            Oferta::crear($_POST, $id_empresa);
            $mensaje = "Oferta creada correctamente.";
        }

        require '../app/views/empresa/crear_oferta.php';
    }
}
?>
