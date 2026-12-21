<?php
require_once __DIR__ . '/Clasificacion.php';
require_once __DIR__ . '/Partido.php';

class Liga {
    public function obtenerResumen() {
        $clasificacionModel = new Clasificacion();
        $clasificacion = $clasificacionModel->obtenerClasificacion();
        $tabla = $clasificacion['tabla'];

        // Solo partidos entre equipos aprobados (los mismos que forman la clasificación)
        $idsAprobados = [];
        foreach ($tabla as $fila) {
            $idsAprobados[(int) $fila['id_equipo']] = true;
        }

        $partidoModel = new Partido();
        $partidos = $partidoModel->obtenerTodosConDetalles();

        $resultados = [];
        $proximos = [];
        $partidosPendientes = 0;

        // obtenerTodosConDetalles() devuelve los partidos ordenados por fecha descendente
        foreach ($partidos as $partido) {
            $idLocal = (int) $partido['id_equipo_local'];
            $idVisitante = (int) $partido['id_equipo_visitante'];

            if (!isset($idsAprobados[$idLocal]) || !isset($idsAprobados[$idVisitante])) {
                continue;
            }

            $esFinalizado = in_array($partido['estado'], ['FINALIZADO', 'ACTA_CERRADA'], true)
                && $partido['goles_local'] !== null
                && $partido['goles_visitante'] !== null;

            if ($esFinalizado) {
                if (count($resultados) < 3) {
                    $resultados[] = $partido;
                }
            } elseif ($partido['estado'] === 'PROGRAMADO') {
                $partidosPendientes++;
                $proximos[] = $partido;
            }
        }

        // Próximos partidos: orden ascendente por fecha y como máximo 3
        usort($proximos, function ($a, $b) {
            return strtotime($a['fecha_hora']) <=> strtotime($b['fecha_hora']);
        });
        $proximos = array_slice($proximos, 0, 3);

        return [
            'equipos' => $tabla,
            'total_equipos' => count($tabla),
            'partidos_jugados' => $clasificacion['partidos_finalizados'],
            'partidos_pendientes' => $partidosPendientes,
            'top5' => array_slice($tabla, 0, 5),
            'resultados' => $resultados,
            'proximos' => $proximos
        ];
    }
}
