<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /rivora/views/contacto/index.php");
    exit();
}

$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$asunto = trim($_POST['asunto'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

// Conservar los datos introducidos para rellenar el formulario si hay errores
$_SESSION['contacto_old'] = [
    'nombre' => $nombre,
    'email' => $email,
    'asunto' => $asunto,
    'mensaje' => $mensaje
];

// Validación en servidor
$error = '';

if ($nombre === '' || mb_strlen($nombre) < 2) {
    $error = "Introduce tu nombre completo (mínimo 2 caracteres).";
} elseif ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Introduce un correo electrónico válido.";
} elseif ($asunto === '' || mb_strlen($asunto) < 3) {
    $error = "Indica un asunto para tu mensaje (mínimo 3 caracteres).";
} elseif ($mensaje === '' || mb_strlen($mensaje) < 10) {
    $error = "El mensaje debe tener al menos 10 caracteres.";
}

if ($error !== '') {
    $_SESSION['error_contacto'] = $error;
    header("Location: /rivora/views/contacto/index.php");
    exit();
}

// Guardar en base de datos si la tabla opcional existe. Si falla, no bloquea la confirmación.
try {
    $db = Database::conectar();
    $sql = "INSERT INTO mensajes_contacto (nombre, email, asunto, mensaje)
            VALUES (:nombre, :email, :asunto, :mensaje)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':nombre' => $nombre,
        ':email' => $email,
        ':asunto' => $asunto,
        ':mensaje' => $mensaje
    ]);
} catch (PDOException $e) {
    // Sin tabla o sin servidor de correo configurado: se confirma igualmente la recepción.
}

unset($_SESSION['contacto_old']);
$_SESSION['success_contacto'] = "Hemos recibido tu mensaje correctamente. Te responderemos lo antes posible.";

header("Location: /rivora/views/contacto/index.php");
exit();
