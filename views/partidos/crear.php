<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Equipo.php';
require_once __DIR__ . '/../../models/Jornada.php';
require_once __DIR__ . '/../../models/Instalacion.php';
require_once __DIR__ . '/../../models/Usuario.php';

requerirRol(['ADMIN']);

$equipoModel = new Equipo();
$jornadaModel = new Jornada();
$instalacionModel = new Instalacion();
$usuarioModel = new Usuario();

$equipos = $equipoModel->obtenerAprobados();
$jornadas = $jornadaModel->obtenerTodas();
$instalaciones = $instalacionModel->obtenerActivas();
$arbitros = $usuarioModel->obtenerArbitros();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Partido - RIVORA</title>
    <?php require_once __DIR__ . '/../layouts/head_assets.php'; ?>
</head>
<body class="bg-light">

<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h1 class="h5 mb-0">Programar Nuevo Partido</h1>
                    <a href="/rivora/views/partidos/index.php" class="btn btn-sm btn-light">Volver</a>
                </div>
                <div class="card-body p-4">

                    <!-- Mensajes de error -->
                    <?php if (isset($_SESSION['error_partido'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($_SESSION['error_partido']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['error_partido']); ?>
                    <?php endif; ?>

                    <?php if (empty($equipos)): ?>
                        <div class="alert alert-warning" role="alert">
                            No hay equipos con estado APROBADO. Aprueba al menos dos equipos antes de programar un partido.
                        </div>
                    <?php endif; ?>

                    <form action="/rivora/controllers/PartidoController.php" method="POST">
                        <input type="hidden" name="action" value="crear">

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="fecha" class="form-label">Fecha *</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" min="<?= date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="hora" class="form-label">Hora *</label>
                                <input type="time" class="form-control" id="hora" name="hora" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="id_equipo_local" class="form-label">Equipo local *</label>
                            <select class="form-select" id="id_equipo_local" name="id_equipo_local" required>
                                <option value="">Selecciona un equipo...</option>
                                <?php foreach ($equipos as $equipo): ?>
                                    <option value="<?= htmlspecialchars($equipo['id_equipo']); ?>">
                                        <?= htmlspecialchars($equipo['nombre_equipo']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="id_equipo_visitante" class="form-label">Equipo visitante *</label>
                            <select class="form-select" id="id_equipo_visitante" name="id_equipo_visitante" required>
                                <option value="">Selecciona un equipo...</option>
                                <?php foreach ($equipos as $equipo): ?>
                                    <option value="<?= htmlspecialchars($equipo['id_equipo']); ?>">
                                        <?= htmlspecialchars($equipo['nombre_equipo']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">El equipo visitante debe ser distinto del equipo local.</div>
                        </div>

                        <div class="mb-3">
                            <label for="id_jornada" class="form-label">Jornada *</label>
                            <select class="form-select" id="id_jornada" name="id_jornada" required>
                                <option value="">Selecciona una jornada...</option>
                                <?php foreach ($jornadas as $jornada): ?>
                                    <option value="<?= htmlspecialchars($jornada['id_jornada']); ?>">
                                        Jornada <?= htmlspecialchars($jornada['numero_jornada']); ?> -
                                        <?= htmlspecialchars($jornada['nombre_torneo']); ?>
                                        (<?= htmlspecialchars(date('d/m/Y', strtotime($jornada['fecha_prevista']))); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="id_instalacion" class="form-label">Instalación / lugar *</label>
                            <select class="form-select" id="id_instalacion" name="id_instalacion" required>
                                <option value="">Selecciona una instalación...</option>
                                <?php foreach ($instalaciones as $instalacion): ?>
                                    <option value="<?= htmlspecialchars($instalacion['id_instalacion']); ?>">
                                        <?= htmlspecialchars($instalacion['nombre_recinto']); ?> -
                                        <?= htmlspecialchars($instalacion['pista']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="id_arbitro" class="form-label">Árbitro</label>
                            <select class="form-select" id="id_arbitro" name="id_arbitro">
                                <option value="">Sin asignar</option>
                                <?php foreach ($arbitros as $arbitro): ?>
                                    <option value="<?= htmlspecialchars($arbitro['id_usuario']); ?>">
                                        <?= htmlspecialchars($arbitro['nombre'] . ' ' . $arbitro['apellidos']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/rivora/views/partidos/index.php" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Programar Partido</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const selectLocal = document.getElementById('id_equipo_local');
    const selectVisitante = document.getElementById('id_equipo_visitante');

    function validarEquiposDistintos() {
        if (selectLocal.value !== '' && selectLocal.value === selectVisitante.value) {
            selectVisitante.setCustomValidity('El equipo visitante no puede ser el mismo que el local.');
        } else {
            selectVisitante.setCustomValidity('');
        }
    }

    selectLocal.addEventListener('change', validarEquiposDistintos);
    selectVisitante.addEventListener('change', validarEquiposDistintos);
</script>
</body>
</html>
