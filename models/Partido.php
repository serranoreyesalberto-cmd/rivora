<?php
require_once __DIR__ . '/../config/Database.php';

class Partido {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function obtenerTodos() {
        $sql = "SELECT * FROM partidos ORDER BY id_partido DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}