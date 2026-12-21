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

    public function obtenerTodosConDelegado() {
        $sql = "SELECT e.*,
                       CONCAT(u.nombre, ' ', u.apellidos) AS nombre_delegado,
                       u.email AS email_delegado
                FROM equipos e
                LEFT JOIN usuarios u ON u.id_usuario = e.id_delegado
                ORDER BY e.nombre_equipo ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id) {
        $sql = "SELECT * FROM equipos WHERE id_equipo = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function obtenerPorDelegado($id_delegado) {
        $sql = "SELECT * FROM equipos WHERE id_delegado = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id_delegado]);
        return $stmt->fetch();
    }

    public function obtenerAprobados() {
        $sql = "SELECT * FROM equipos WHERE estado_inscripcion = 'APROBADO' ORDER BY nombre_equipo ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function crear($nombre_equipo, $color_equipacion, $telefono_contacto_alt, $id_torneo, $id_delegado, $estado_inscripcion, $escudo_url = null) {
        $sql = "INSERT INTO equipos (nombre_equipo, color_equipacion, telefono_contacto_alt, id_torneo, id_delegado, estado_inscripcion, escudo_url) VALUES (:nombre, :color, :telefono, :torneo, :delegado, :estado, :escudo)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $nombre_equipo,
            ':color' => $color_equipacion,
            ':telefono' => $telefono_contacto_alt,
            ':torneo' => $id_torneo,
            ':delegado' => $id_delegado,
            ':estado' => $estado_inscripcion,
            ':escudo' => $escudo_url
        ]);
    }

    public function cambiarEstado($id_equipo, $estado_inscripcion) {
        $estadosPermitidos = ['PENDIENTE', 'APROBADO', 'RECHAZADO'];
        if (!in_array($estado_inscripcion, $estadosPermitidos, true)) {
            return false;
        }

        $sql = "UPDATE equipos SET estado_inscripcion = :estado WHERE id_equipo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id_equipo,
            ':estado' => $estado_inscripcion
        ]);
    }

    public function actualizar($id_equipo, $nombre_equipo, $color_equipacion, $telefono_contacto_alt, $estado_inscripcion, $id_torneo) {
    $sql = "UPDATE equipos 
            SET nombre_equipo = :nombre, 
                color_equipacion = :color, 
                telefono_contacto_alt = :telefono, 
                estado_inscripcion = :estado, 
                id_torneo = :torneo 
            WHERE id_equipo = :id";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        ':id' => $id_equipo,
        ':nombre' => $nombre_equipo,
        ':color' => $color_equipacion,
        ':telefono' => $telefono_contacto_alt,
        ':estado' => $estado_inscripcion,
        ':torneo' => $id_torneo
    ]);
}

    public function eliminar($id_equipo) {
        $sql = "DELETE FROM equipos WHERE id_equipo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id_equipo]);
    }
}