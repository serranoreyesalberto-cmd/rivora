<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Equipo.php';

requerirLogin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    $_SESSION['error_equipo'] = "ID de equipo no válido.";
    header("Location: /rivora/views/equipos/index.php");
    exit();
}

$equipoModel = new Equipo();
$equipo = $equipoModel->obtenerPorId($id);

if (!$equipo) {
    $_SESSION['error_equipo'] = "El equipo no existe.";
    header("Location: /rivora/views/equipos/index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Equipo - RIVORA</title>
    <?php require_once __DIR__ . '/../layouts/head_assets.php'; ?>
</head>
<body class="bg-light">

<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h1 class="h5 mb-0">Editar Equipo #<?= htmlspecialchars($equipo['id_equipo']) ?></h1>
                    <a href="/rivora/views/equipos/index.php" class="btn btn-sm btn-light">Volver</a>
                </div>
                <div class="card-body p-4">

                    <!-- Mensajes de error -->
                    <?php if (isset($_SESSION['error_equipo'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($_SESSION['error_equipo']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['error_equipo']); ?>
                    <?php endif; ?>

                    <form action="/rivora/controllers/EquipoController.php" method="POST">
                        <input type="hidden" name="action" value="actualizar">
                        <input type="hidden" name="id_equipo" value="<?= htmlspecialchars($equipo['id_equipo']) ?>">

                        <div class="mb-3">
                            <label for="nombre_equipo" class="form-label">Nombre del equipo *</label>
                            <input type="text" class="form-control" id="nombre_equipo" name="nombre_equipo" 
                                   value="<?= htmlspecialchars($equipo['nombre_equipo']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="color_equipacion" class="form-label">Color de equipación</label>
                            <input type="text" class="form-control" id="color_equipacion" name="color_equipacion" 
                                   value="<?= htmlspecialchars($equipo['color_equipacion'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="telefono_contacto_alt" class="form-label">Teléfono de contacto alternativo</label>
                            <input type="text" class="form-control" id="telefono_contacto_alt" name="telefono_contacto_alt" 
                                   value="<?= htmlspecialchars($equipo['telefono_contacto_alt'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label for="estado_inscripcion" class="form-label">Estado de inscripción</label>
                            <select class="form-select" id="estado_inscripcion" name="estado_inscripcion">
                                <option value="PENDIENTE" <?= $equipo['estado_inscripcion'] === 'PENDIENTE' ? 'selected' : '' ?>>PENDIENTE</option>
                                <option value="CONFIRMADO" <?= $equipo['estado_inscripcion'] === 'CONFIRMADO' ? 'selected' : '' ?>>CONFIRMADO</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="id_torneo" class="form-label">ID del torneo *</label>
                            <input type="number" class="form-control" id="id_torneo" name="id_torneo" min="1" 
                                   value="<?= htmlspecialchars($equipo['id_torneo']) ?>" required>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/rivora/views/equipos/index.php" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-warning">Guardar Cambios</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>