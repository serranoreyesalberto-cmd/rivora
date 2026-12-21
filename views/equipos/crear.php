<?php
require_once __DIR__ . '/../../config/auth.php';
requerirLogin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Equipo - RIVORA</title>
    <?php require_once __DIR__ . '/../layouts/head_assets.php'; ?>
</head>
<body class="bg-light">

<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h1 class="h5 mb-0">Registrar Nuevo Equipo</h1>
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

                    <form action="/rivora/controllers/EquipoController.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="crear">

                        <div class="mb-3">
                            <label for="nombre_equipo" class="form-label">Nombre del equipo *</label>
                            <input type="text" class="form-control" id="nombre_equipo" name="nombre_equipo" required>
                        </div>

                        <div class="mb-3">
                            <label for="color_equipacion" class="form-label">Color de equipación</label>
                            <input type="text" class="form-control" id="color_equipacion" name="color_equipacion" placeholder="Ej: Rojo y blanco">
                        </div>

                        <div class="mb-3">
                            <label for="telefono_contacto_alt" class="form-label">Teléfono de contacto alternativo</label>
                            <input type="text" class="form-control" id="telefono_contacto_alt" name="telefono_contacto_alt" placeholder="Ej: 600123456">
                        </div>

                        <div class="mb-4">
                            <label for="id_torneo" class="form-label">ID del torneo *</label>
                            <input type="number" class="form-control" id="id_torneo" name="id_torneo" min="1" required>
                            <div class="form-text">Introduce el ID de un torneo existente en la base de datos (por ejemplo, 1).</div>
                        </div>

                        <div class="mb-4">
                            <label for="escudo" class="form-label">Escudo del equipo (opcional)</label>
                            <input type="file" class="form-control" id="escudo" name="escudo" accept="image/*">
                            <div class="form-text">Formatos recomendados: PNG, JPG o WEBP.</div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/rivora/views/equipos/index.php" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Guardar Equipo</button>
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