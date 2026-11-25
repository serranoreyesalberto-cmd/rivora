<?php
require_once __DIR__ . '/config/Database.php';
$conexion = Database::conectar();
echo "<h1>Conexión exitosa con la base de datos RIVORA</h1>";