<?php
require_once __DIR__ . '/../config/Database.php';

class Instalacion {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function obtenerActivas() {
        $sql = "SELECT * FROM instalaciones WHERE activa = TRUE ORDER BY nombre_recinto ASC, pista ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
