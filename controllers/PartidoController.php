<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Partido.php';
require_once __DIR__ . '/../models/Equipo.php';

requerirLogin();

$partidoModel = new Partido();
$equipoModel = new Equipo();

// ELIMINAR PARTIDO (por GET, solo ADMIN)
if (isset($_GET['action']) && $_GET['action'] === 'eliminar' && isset($_GET['id'])) {
    requerirRol(['ADMIN']);
    $id = (int) $_GET['id'];

    if ($partidoModel->eliminar($id)) {
        $_SESSION['success_partido'] = "Partido eliminado correctamente.";
    } else {
        $_SESSION['error_partido'] = "Error al eliminar el partido.";
    }

    header("Location: /rivora/views/partidos/index.php");
    exit();
}

// Crear partido / registrar resultado (por POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // Crear partido (solo ADMIN)
    if ($action === 'crear') {
        requerirRol(['ADMIN']);

        $fecha = trim($_POST['fecha'] ?? '');
        $hora = trim($_POST['hora'] ?? '');
        $id_equipo_local = (int) ($_POST['id_equipo_local'] ?? 0);
        $id_equipo_visitante = (int) ($_POST['id_equipo_visitante'] ?? 0);
        $id_jornada = (int) ($_POST['id_jornada'] ?? 0);
        $id_instalacion = (int) ($_POST['id_instalacion'] ?? 0);
        $id_arbitro = !empty($_POST['id_arbitro']) ? (int) $_POST['id_arbitro'] : null;

        if (empty($fecha) || empty($hora) || $id_equipo_local <= 0 || $id_equipo_visitante <= 0 || $id_jornada <= 0 || $id_instalacion <= 0) {
            $_SESSION['error_partido'] = "La fecha, la hora, los equipos, la jornada y la instalación son obligatorios.";
            header("Location: /rivora/views/partidos/crear.php");
            exit();
        }

        if ($id_equipo_local === $id_equipo_visitante) {
            $_SESSION['error_partido'] = "El equipo local y el equipo visitante no pueden ser el mismo.";
            header("Location: /rivora/views/partidos/crear.php");
            exit();
        }

        $equipoLocal = $equipoModel->obtenerPorId($id_equipo_local);
        $equipoVisitante = $equipoModel->obtenerPorId($id_equipo_visitante);

        if (!$equipoLocal || !$equipoVisitante
            || $equipoLocal['estado_inscripcion'] !== 'APROBADO'
            || $equipoVisitante['estado_inscripcion'] !== 'APROBADO') {
            $_SESSION['error_partido'] = "Solo se pueden programar partidos entre equipos con estado APROBADO.";
            header("Location: /rivora/views/partidos/crear.php");
            exit();
        }

        $fecha_hora = $fecha . ' ' . $hora . ':00';

        if (!DateTime::createFromFormat('Y-m-d H:i:s', $fecha_hora)) {
            $_SESSION['error_partido'] = "La fecha o la hora del partido no son válidas.";
            header("Location: /rivora/views/partidos/crear.php");
            exit();
        }

        try {
            $creado = $partidoModel->crear($fecha_hora, $id_jornada, $id_equipo_local, $id_equipo_visitante, $id_instalacion, $id_arbitro);
        } catch (PDOException $e) {
            $_SESSION['error_partido'] = "No se pudo programar el partido. Ejecuta sql/partidos.sql para actualizar la tabla partidos.";
            header("Location: /rivora/views/partidos/crear.php");
            exit();
        }

        if ($creado) {
            $_SESSION['success_partido'] = "Partido programado correctamente.";
            header("Location: /rivora/views/partidos/index.php");
            exit();
        } else {
            $_SESSION['error_partido'] = "Error al programar el partido.";
            header("Location: /rivora/views/partidos/crear.php");
            exit();
        }
    }

    // Registrar / editar resultado (ADMIN y ARBITRO)
    if ($action === 'resultado') {
        requerirRol(['ADMIN', 'ARBITRO']);

        $id_partido = (int) ($_POST['id_partido'] ?? 0);
        $goles_local = $_POST['goles_local'] ?? '';
        $goles_visitante = $_POST['goles_visitante'] ?? '';

        if ($id_partido <= 0 || $goles_local === '' || $goles_visitante === ''
            || !is_numeric($goles_local) || !is_numeric($goles_visitante)
            || (int) $goles_local < 0 || (int) $goles_visitante < 0) {
            $_SESSION['error_partido'] = "Introduce un resultado válido (goles de local y visitante).";
            header("Location: /rivora/views/partidos/resultado.php?id=" . $id_partido);
            exit();
        }

        try {
            $guardado = $partidoModel->registrarResultado($id_partido, (int) $goles_local, (int) $goles_visitante);
        } catch (PDOException $e) {
            $_SESSION['error_partido'] = "No se pudo guardar el resultado. Ejecuta sql/partidos.sql para habilitar el estado FINALIZADO.";
            header("Location: /rivora/views/partidos/resultado.php?id=" . $id_partido);
            exit();
        }

        if ($guardado) {
            $_SESSION['success_partido'] = "Resultado guardado. El partido se ha marcado como FINALIZADO.";
            header("Location: /rivora/views/partidos/index.php");
            exit();
        } else {
            $_SESSION['error_partido'] = "Error al guardar el resultado.";
            header("Location: /rivora/views/partidos/resultado.php?id=" . $id_partido);
            exit();
        }
    }
}

header("Location: /rivora/views/partidos/index.php");
exit();
