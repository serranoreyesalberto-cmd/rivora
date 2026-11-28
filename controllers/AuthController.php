<?php
session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Usuario.php';

// Cerrar sesión si llega ?action=logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header("Location: /rivora/index.php");
    exit();
}

// Procesar formulario de inicio de sesión
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $database = new Database();
    $db = $database->conectar();
    $usuarioModel = new Usuario($db);

    $usuario = $usuarioModel->buscarPorEmail($email);

    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['user_id'] = $usuario['id_usuario'];
        $_SESSION['user_nombre'] = $usuario['nombre'];
        $_SESSION['user_email'] = $usuario['email'];
        $_SESSION['user_rol'] = $usuario['rol'];

        header("Location: /rivora/index.php");
        exit();
    } else {
        $_SESSION["error_login"] = "Correo o contraseña incorrectos.";
        header("Location: /rivora/views/auth/login.php");
        exit();
    }
}