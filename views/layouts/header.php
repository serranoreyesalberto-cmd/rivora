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

        <title>RIVORA - La nueva forma de vivir tu liga</title>

        <?php require_once __DIR__ . '/head_assets.php'; ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    </head>

    <body>
        <?php require_once __DIR__ . '/navbar.php'; ?>

        <main class="container my-4">
