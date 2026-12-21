<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Equipo.php';
require_once __DIR__ . '/../config/cloudinary.php';

requerirLogin();

$equipoModel = new Equipo();

// ELIMINAR EQUIPO (por GET)
if (isset($_GET['action']) && $_GET['action'] === 'eliminar' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    if ($equipoModel->eliminar($id)) {
        $_SESSION['success_equipo'] = "Equipo eliminado correctamente.";
    } else {
        $_SESSION['error_equipo'] = "Error al eliminar el equipo.";
    }

    header("Location: /rivora/views/equipos/index.php");
    exit();
}

// Crear equipo (por POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'crear') {
        $nombre_equipo = trim($_POST['nombre_equipo'] ?? '');
        $color_equipacion = trim($_POST['color_equipacion'] ?? '');
        $telefono_contacto_alt = trim($_POST['telefono_contacto_alt'] ?? '');
        $id_torneo = trim($_POST['id_torneo'] ?? '');
        $id_delegado = $_SESSION['user_id'];

        if (empty($nombre_equipo) || empty($id_torneo)) {
            $_SESSION['error_equipo'] = "El nombre del equipo y el torneo son obligatorios.";
            header("Location: /rivora/views/equipos/crear.php");
            exit();
        }

        $estado_inscripcion = 'PENDIENTE';

        $escudo_url = null;
        if (isset($_FILES['escudo']) && $_FILES['escudo']['error'] === UPLOAD_ERR_OK) {
            $escudo_url = subirEscudoACloudinary($_FILES['escudo']['tmp_name']);
        }

        if ($equipoModel->crear($nombre_equipo, $color_equipacion, $telefono_contacto_alt, $id_torneo, $id_delegado, $estado_inscripcion, $escudo_url)) {
            $_SESSION['success_equipo'] = "Equipo creado correctamente.";
            header("Location: /rivora/views/equipos/index.php");
            exit();
        } else {
            $_SESSION['error_equipo'] = "Error al crear el equipo.";
            header("Location: /rivora/views/equipos/crear.php");
            exit();
        }
    }

    // Actualizar equipo
    if ($action === 'actualizar') {
        $id_equipo = (int) ($_POST['id_equipo'] ?? 0);
        $nombre_equipo = trim($_POST['nombre_equipo'] ?? '');
        $color_equipacion = trim($_POST['color_equipacion'] ?? '');
        $telefono_contacto_alt = trim($_POST['telefono_contacto_alt'] ?? '');
        $estado_inscripcion = trim($_POST['estado_inscripcion'] ?? 'PENDIENTE');
        $id_torneo = trim($_POST['id_torneo'] ?? '');

        if ($id_equipo <= 0 || empty($nombre_equipo) || empty($id_torneo)) {
            $_SESSION['error_equipo'] = "Faltan datos obligatorios para actualizar el equipo.";
            header("Location: /rivora/views/equipos/editar.php?id=" . $id_equipo);
            exit();
        }

        if ($equipoModel->actualizar($id_equipo, $nombre_equipo, $color_equipacion, $telefono_contacto_alt, $estado_inscripcion, $id_torneo)) {
            $_SESSION['success_equipo'] = "Equipo actualizado correctamente.";
            header("Location: /rivora/views/equipos/index.php");
            exit();
        } else {
            $_SESSION['error_equipo'] = "Error al actualizar el equipo.";
            header("Location: /rivora/views/equipos/editar.php?id=" . $id_equipo);
            exit();
        }
    }
}