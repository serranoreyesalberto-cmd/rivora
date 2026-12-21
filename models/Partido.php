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

    public function obtenerProximosPorEquipo($id_equipo) {
        $sql = "SELECT p.*,
                       el.nombre_equipo AS nombre_local,
                       ev.nombre_equipo AS nombre_visitante,
                       i.nombre_recinto,
                       i.pista,
                       j.numero_jornada
                FROM partidos p
                INNER JOIN equipos el ON el.id_equipo = p.id_equipo_local
                INNER JOIN equipos ev ON ev.id_equipo = p.id_equipo_visitante
                LEFT JOIN instalaciones i ON i.id_instalacion = p.id_instalacion
                LEFT JOIN jornadas j ON j.id_jornada = p.id_jornada
                WHERE (p.id_equipo_local = :id_local OR p.id_equipo_visitante = :id_visitante)
                  AND p.estado = 'PROGRAMADO'
                ORDER BY p.fecha_hora ASC
                LIMIT 5";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_local' => $id_equipo,
            ':id_visitante' => $id_equipo
        ]);
        return $stmt->fetchAll();
    }
}