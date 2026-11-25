<?php
require_once __DIR__ . '/../config/Database.php';

class Equipo {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function obtenerTodos() {
        $sql = "SELECT * FROM equipos ORDER BY nombre_equipo ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}