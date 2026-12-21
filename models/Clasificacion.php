<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Equipo.php';

class Clasificacion {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    public function obtenerClasificacion() {
        $equipoModel = new Equipo();
        $equipos = $equipoModel->obtenerAprobados();

        // Inicializar todos los equipos APROBADO a cero
        $tabla = [];
        foreach ($equipos as $equipo) {
            $id = (int) $equipo['id_equipo'];
            $tabla[$id] = [
                'id_equipo' => $id,
                'nombre_equipo' => $equipo['nombre_equipo'],
                'escudo_url' => $equipo['escudo_url'],
                'pj' => 0,
                'pg' => 0,
                'pe' => 0,
                'pp' => 0,
                'gf' => 0,
                'gc' => 0,
                'dg' => 0,
                'pts' => 0
            ];
        }

        // Partidos finalizados con resultado
        $sql = "SELECT id_equipo_local, id_equipo_visitante, goles_local, goles_visitante
                FROM partidos
                WHERE estado IN ('FINALIZADO', 'ACTA_CERRADA')
                  AND goles_local IS NOT NULL
                  AND goles_visitante IS NOT NULL";
        $stmt = $this->db->query($sql);
        $partidos = $stmt->fetchAll();

        $partidosFinalizados = 0;

        foreach ($partidos as $partido) {
            $idLocal = (int) $partido['id_equipo_local'];
            $idVisitante = (int) $partido['id_equipo_visitante'];

            // Solo cuentan los partidos entre equipos aprobados de la tabla
            if (!isset($tabla[$idLocal]) || !isset($tabla[$idVisitante])) {
                continue;
            }

            $golesLocal = (int) $partido['goles_local'];
            $golesVisitante = (int) $partido['goles_visitante'];

            $tabla[$idLocal]['pj']++;
            $tabla[$idVisitante]['pj']++;

            $tabla[$idLocal]['gf'] += $golesLocal;
            $tabla[$idLocal]['gc'] += $golesVisitante;
            $tabla[$idVisitante]['gf'] += $golesVisitante;
            $tabla[$idVisitante]['gc'] += $golesLocal;

            if ($golesLocal > $golesVisitante) {
                $tabla[$idLocal]['pg']++;
                $tabla[$idLocal]['pts'] += 3;
                $tabla[$idVisitante]['pp']++;
            } elseif ($golesLocal < $golesVisitante) {
                $tabla[$idVisitante]['pg']++;
                $tabla[$idVisitante]['pts'] += 3;
                $tabla[$idLocal]['pp']++;
            } else {
                $tabla[$idLocal]['pe']++;
                $tabla[$idVisitante]['pe']++;
                $tabla[$idLocal]['pts']++;
                $tabla[$idVisitante]['pts']++;
            }

            $partidosFinalizados++;
        }

        foreach ($tabla as &$fila) {
            $fila['dg'] = $fila['gf'] - $fila['gc'];
        }
        unset($fila);

        $filas = array_values($tabla);

        // Ordenación: PTS descendente, DG descendente, GF descendente
        usort($filas, function ($a, $b) {
            if ($b['pts'] !== $a['pts']) {
                return $b['pts'] <=> $a['pts'];
            }
            if ($b['dg'] !== $a['dg']) {
                return $b['dg'] <=> $a['dg'];
            }
            if ($b['gf'] !== $a['gf']) {
                return $b['gf'] <=> $a['gf'];
            }
            return strcasecmp($a['nombre_equipo'], $b['nombre_equipo']);
        });

        foreach ($filas as $i => &$fila) {
            $fila['posicion'] = $i + 1;
        }
        unset($fila);

        return [
            'tabla' => $filas,
            'partidos_finalizados' => $partidosFinalizados
        ];
    }
}
