<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Función para requerir que el usuario esté logueado
    function requerirLogin() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error_login'] = "Debes iniciar sesión para acceder a esa sección.";
            header("Location: /rivora/views/auth/login.php");
            exit();
        }
    }

    // Función para requerir un rol específico
    function requerirRol($rolesPermitidos) {
        requerirLogin(); // Asegurarse de que el usuario esté logueado
        if (!in_array($_SESSION['user_rol'] ?? '', $rolesPermitidos)) {
            $_SESSION['error_general'] = "No tienes permisos para acceder a esa sección.";
            header("Location: /rivora/index.php");
            exit();
        }
    }

    // Devuelve true si el usuario actual es ADMIN
    function esAdmin() {
        return ($_SESSION['user_rol'] ?? '') === 'ADMIN';
    }

    // Devuelve true si el usuario tiene alguno de los roles indicados
    function tieneRol($roles) {
        return in_array($_SESSION['user_rol'] ?? '', $roles);
    }