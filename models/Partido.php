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

    private function selectConDetalles() {
        return "SELECT p.*,
                       el.nombre_equipo AS nombre_local,
                       el.escudo_url AS escudo_local,
                       ev.nombre_equipo AS nombre_visitante,
                       ev.escudo_url AS escudo_visitante,
                       i.nombre_recinto,
                       i.pista,
                       j.numero_jornada,
                       CONCAT(u.nombre, ' ', u.apellidos) AS nombre_arbitro
                FROM partidos p
                INNER JOIN equipos el ON el.id_equipo = p.id_equipo_local
                INNER JOIN equipos ev ON ev.id_equipo = p.id_equipo_visitante
                LEFT JOIN instalaciones i ON i.id_instalacion = p.id_instalacion
                LEFT JOIN jornadas j ON j.id_jornada = p.id_jornada
                LEFT JOIN usuarios u ON u.id_usuario = p.id_arbitro";
    }

    public function obtenerTodosConDetalles() {
        $sql = $this->selectConDetalles() . " ORDER BY p.fecha_hora DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function obtenerPorIdConDetalles($id) {
        $sql = $this->selectConDetalles() . " WHERE p.id_partido = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function crear($fecha_hora, $id_jornada, $id_equipo_local, $id_equipo_visitante, $id_instalacion, $id_arbitro = null) {
        $sql = "INSERT INTO partidos (fecha_hora, estado, id_jornada, id_equipo_local, id_equipo_visitante, id_instalacion, id_arbitro)
                VALUES (:fecha_hora, 'PROGRAMADO', :jornada, :local, :visitante, :instalacion, :arbitro)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':fecha_hora' => $fecha_hora,
            ':jornada' => $id_jornada,
            ':local' => $id_equipo_local,
            ':visitante' => $id_equipo_visitante,
            ':instalacion' => $id_instalacion,
            ':arbitro' => $id_arbitro
        ]);
    }

    public function registrarResultado($id_partido, $goles_local, $goles_visitante) {
        $sql = "UPDATE partidos
                SET goles_local = :local,
                    goles_visitante = :visitante,
                    estado = 'FINALIZADO'
                WHERE id_partido = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id_partido,
            ':local' => $goles_local,
            ':visitante' => $goles_visitante
        ]);
    }

    public function eliminar($id_partido) {
        $sql = "DELETE FROM partidos WHERE id_partido = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id_partido]);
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