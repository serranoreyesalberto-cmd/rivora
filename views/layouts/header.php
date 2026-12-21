<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
?>

<!DOCTYPE html>
<html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>RIVORA - Gestión de ligas locales</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="/rivora/public/css/styles.css">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    </head>

    <body>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="/rivora/index.php">RIVORA</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/rivora/views/partidos/index.php">Partidos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/rivora/views/clasificacion/index.php">Clasificación</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/rivora/views/liga/index.php">Liga</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/rivora/views/estadisticas/index.php">Estadísticas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/rivora/views/contacto/index.php">Contacto</a>
                        </li>
                        <li class="nav-item ms-lg-3 d-flex align-items-center">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <span class="navbar-text text-white me-2">Hola, <?= htmlspecialchars($_SESSION['user_nombre']); ?></span>
                                <a class="btn btn-outline-danger btn-sm" href="/rivora/controllers/AuthController.php?action=logout">Cerrar Sesión</a>
                            <?php else: ?>
                                <a class="btn btn-primary btn-sm" href="/rivora/views/auth/login.php">Iniciar Sesión</a>
                            <?php endif; ?>
                        </li>
                        
                    </ul>
                </div>
            </div>
        </nav>

        <main class="container my-4">



        