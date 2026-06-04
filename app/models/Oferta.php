<?php
require_once '../app/config/Database.php';

class Oferta {
    private $conn;
    private $table_name = "ofertas";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Obtener solo ofertas disponibles y vigentes
    public function obtenerDisponibles() {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE estado = 'disponible' 
                  AND fecha_fin >= CURDATE()";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}