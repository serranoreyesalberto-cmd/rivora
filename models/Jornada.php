<?php
require_once __DIR__ . '/../config/Database.php';

class Jornada {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function obtenerTodas() {
        $sql = "SELECT j.*, t.nombre AS nombre_torneo
                FROM jornadas j
                INNER JOIN torneos t ON t.id_torneo = j.id_torneo
                ORDER BY j.fecha_prevista ASC, j.numero_jornada ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
