<?php
session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Usuario.php';

// Cerrar sesión si llega ?action=logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header("Location: /rivora/views/auth/login.php");
    exit();
}

// Procesar formularios (login o register)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? 'login';
    $usuarioModel = new Usuario();

    // --- REGISTRO DE NUEVO USUARIO ---
    if ($action === 'register') {
        $nombre = trim($_POST["nombre"] ?? "");
        $apellidos = trim($_POST["apellidos"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $telefono = trim($_POST["telefono"] ?? "");
        $password = $_POST["password"] ?? "";
        $confirm_password = $_POST["confirm_password"] ?? "";

        // Validaciones de backend
        if (empty($nombre) || empty($apellidos) || empty($email) || empty($telefono) || empty($password)) {
            $_SESSION["error_register"] = "Todos los campos son obligatorios.";
            header("Location: /rivora/views/auth/register.php");
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION["error_register"] = "El formato del correo electrónico no es válido.";
            header("Location: /rivora/views/auth/register.php");
            exit();
        }

        if (strlen($password) < 6) {
            $_SESSION["error_register"] = "La contraseña debe tener al menos 6 caracteres.";
            header("Location: /rivora/views/auth/register.php");
            exit();
        }

        if ($password !== $confirm_password) {
            $_SESSION["error_register"] = "Las contraseñas no coinciden.";
            header("Location: /rivora/views/auth/register.php");
            exit();
        }

        if ($usuarioModel->buscarPorEmail($email)) {
            $_SESSION["error_register"] = "Ese correo electrónico ya está registrado.";
            header("Location: /rivora/views/auth/register.php");
            exit();
        }

        // Guardar usuario en MySQL
        if ($usuarioModel->crear($nombre, $apellidos, $email, $password, $telefono)) {
            $_SESSION["success_login"] = "Cuenta creada con éxito. Ya puedes iniciar sesión.";
            header("Location: /rivora/views/auth/login.php");
            exit();
        } else {
            $_SESSION["error_register"] = "Error al crear la cuenta. Inténtalo de nuevo.";
            header("Location: /rivora/views/auth/register.php");
            exit();
        }
    }

    // --- INICIO DE SESIÓN ---
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $usuario = $usuarioModel->buscarPorEmail($email);

    if ($usuario && password_verify($password, $usuario['password'])) {
        $_SESSION['user_id'] = $usuario['id_usuario'];
        $_SESSION['user_nombre'] = $usuario['nombre'];
        $_SESSION['user_email'] = $usuario['email'];
        $_SESSION['user_rol'] = $usuario['rol'];

        header("Location: /rivora/views/equipos/index.php");
        exit();
    } else {
        $_SESSION["error_login"] = "Correo o contraseña incorrectos.";
        header("Location: /rivora/views/auth/login.php");
        exit();
    }
}