<?php
require_once '../app/models/Oferta.php';

class ClienteController {
    public function dashboard() {
        $ofertaModel = new Oferta();
        // Traemos los cupones reales de la DB
        $cupones = $ofertaModel->obtenerDisponibles();

        // Cargamos la vista
        require_once '../app/views/cliente/dashboard.php';
    }
}