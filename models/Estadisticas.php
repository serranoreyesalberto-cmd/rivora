<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Clasificacion.php';

class Estadisticas {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function obtenerEstadisticas() {
        $clasificacionModel = new Clasificacion();
        $clasificacion = $clasificacionModel->obtenerClasificacion();
        $tabla = $clasificacion['tabla'];
        $partidosFinalizados = $clasificacion['partidos_finalizados'];

        $totalEquipos = count($tabla);
        $totalGoles = 0;
        foreach ($tabla as $fila) {
            $totalGoles += $fila['gf'];
        }

        $mediaGoles = $partidosFinalizados > 0 ? $totalGoles / $partidosFinalizados : 0;

        $masGoleador = null;
        $menosGoleado = null;

        if ($partidosFinalizados > 0 && !empty($tabla)) {
            // Equipo más goleador: mayor número de goles a favor
            $candidatosGoleador = $tabla;
            usort($candidatosGoleador, function ($a, $b) {
                if ($b['gf'] !== $a['gf']) {
                    return $b['gf'] <=> $a['gf'];
                }
                if ($b['dg'] !== $a['dg']) {
                    return $b['dg'] <=> $a['dg'];
                }
                return strcasecmp($a['nombre_equipo'], $b['nombre_equipo']);
            });
            $masGoleador = $candidatosGoleador[0];

            // Equipo menos goleado: menor número de goles en contra con al menos 1 partido jugado
            $conPartidos = array_filter($tabla, function ($fila) {
                return $fila['pj'] > 0;
            });
            if (!empty($conPartidos)) {
                usort($conPartidos, function ($a, $b) {
                    if ($a['gc'] !== $b['gc']) {
                        return $a['gc'] <=> $b['gc'];
                    }
                    if ($b['dg'] !== $a['dg']) {
                        return $b['dg'] <=> $a['dg'];
                    }
                    return strcasecmp($a['nombre_equipo'], $b['nombre_equipo']);
                });
                $menosGoleado = $conPartidos[0];
            }
        }

        // Rendimiento ordenado por goles a favor
        $rendimiento = $tabla;
        usort($rendimiento, function ($a, $b) {
            if ($b['gf'] !== $a['gf']) {
                return $b['gf'] <=> $a['gf'];
            }
            if ($b['dg'] !== $a['dg']) {
                return $b['dg'] <=> $a['dg'];
            }
            return strcasecmp($a['nombre_equipo'], $b['nombre_equipo']);
        });

        return [
            'total_equipos' => $totalEquipos,
            'partidos_jugados' => $partidosFinalizados,
            'total_goles' => $totalGoles,
            'media_goles' => $mediaGoles,
            'mas_goleador' => $masGoleador,
            'menos_goleado' => $menosGoleado,
            'mayor_goleada' => $this->obtenerMayorGoleada(),
            'rendimiento' => $rendimiento
        ];
    }

    private function obtenerMayorGoleada() {
        $sql = "SELECT p.*,
                       el.nombre_equipo AS nombre_local,
                       el.escudo_url AS escudo_local,
                       ev.nombre_equipo AS nombre_visitante,
                       ev.escudo_url AS escudo_visitante
                FROM partidos p
                INNER JOIN equipos el ON el.id_equipo = p.id_equipo_local
                INNER JOIN equipos ev ON ev.id_equipo = p.id_equipo_visitante
                WHERE p.estado IN ('FINALIZADO', 'ACTA_CERRADA')
                  AND p.goles_local IS NOT NULL
                  AND p.goles_visitante IS NOT NULL
                  AND el.estado_inscripcion = 'APROBADO'
                  AND ev.estado_inscripcion = 'APROBADO'
                ORDER BY ABS(p.goles_local - p.goles_visitante) DESC,
                         (p.goles_local + p.goles_visitante) DESC,
                         p.fecha_hora DESC
                LIMIT 1";
        $stmt = $this->db->query($sql);
        $partido = $stmt->fetch();

        if (!$partido) {
            return null;
        }

        $partido['diferencia'] = abs((int) $partido['goles_local'] - (int) $partido['goles_visitante']);
        return $partido;
    }
}
