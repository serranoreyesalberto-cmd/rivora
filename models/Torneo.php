<?php
require_once __DIR__ . '/../config/Database.php';

class Torneo {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function obtenerTodos() {
        $sql = "SELECT * FROM torneos ORDER BY fecha_inicio DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}