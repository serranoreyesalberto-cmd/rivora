<?php
require_once __DIR__ . '/../config/Database.php';

class Jugador {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function obtenerTodos() {
        $sql = "SELECT * FROM jugadores ORDER BY id_jugador ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}