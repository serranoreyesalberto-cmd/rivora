<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Equipo.php';
require_once __DIR__ . '/../../models/Partido.php';

requerirRol(['DELEGADO']);

$equipoModel = new Equipo();
$partidoModel = new Partido();

$equipo = $equipoModel->obtenerPorDelegado($_SESSION['user_id']);

$partidos = [];
if ($equipo) {
    try {
        $partidos = $partidoModel->obtenerProximosPorEquipo($equipo['id_equipo']);
    } catch (PDOException $e) {
        $partidos = [];
    }
}

$coloresEstado = [
    'APROBADO' => 'success',
    'PENDIENTE' => 'warning text-dark',
    'RECHAZADO' => 'danger'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Delegado - RIVORA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Panel del Delegado</h1>
            <p class="text-muted mb-0">Consulta la ficha de tu equipo y tus próximos partidos.</p>
        </div>
        <div>
            <a href="/rivora/index.php" class="btn btn-outline-secondary me-2">Volver al inicio</a>
            <a href="/rivora/logout.php" class="btn btn-outline-danger">Cerrar sesión</a>
        </div>
    </div>

    <!-- Mensajes flash -->
    <?php if (isset($_SESSION['error_general'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error_general']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_general']); ?>
    <?php endif; ?>

    <?php if (!$equipo): ?>
        <!-- El delegado todavía no tiene equipo -->
        <div class="card shadow-sm border-warning mb-4">
            <div class="card-body text-center py-5">
                <h2 class="h5 mb-2">Todavía no tienes un equipo registrado</h2>
                <p class="text-muted mb-4">
                    Para participar en la liga y consultar tus partidos, registra primero tu equipo.
                </p>
                <a href="/rivora/views/equipos/crear.php" class="btn btn-primary">Registrar mi equipo</a>
            </div>
        </div>
    <?php else: ?>
        <!-- Ficha del equipo -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Mi equipo</h2>
                <span class="badge bg-<?= $coloresEstado[$equipo['estado_inscripcion']] ?? 'secondary' ?>">
                    <?= htmlspecialchars($equipo['estado_inscripcion']); ?>
                </span>
            </div>
            <div class="card-body p-4">
                <div class="row g-4 align-items-center">
                    <div class="col-md-auto text-center">
                        <?php if (!empty($equipo['escudo_url']) && $equipo['escudo_url'] !== 'default.png'): ?>
                            <img src="<?= htmlspecialchars($equipo['escudo_url']); ?>"
                                alt="Escudo de <?= htmlspecialchars($equipo['nombre_equipo']); ?>"
                                style="width: 96px; height: 96px; object-fit: cover; border-radius: 50%;">
                        <?php else: ?>
                            <div class="rounded-circle bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center mx-auto"
                                style="width: 96px; height: 96px;">
                                <span class="fs-2 fw-bold text-secondary">
                                    <?= htmlspecialchars(mb_strtoupper(mb_substr($equipo['nombre_equipo'], 0, 1))); ?>
                                </span>
                            </div>
                            <span class="text-muted small">Sin escudo</span>
                        <?php endif; ?>
                    </div>

                    <div class="col-md">
                        <h3 class="h4 mb-3"><?= htmlspecialchars($equipo['nombre_equipo']); ?></h3>
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Color de equipación</dt>
                            <dd class="col-sm-8"><?= htmlspecialchars($equipo['color_equipacion'] ?: '-'); ?></dd>

                            <dt class="col-sm-4">Teléfono alternativo</dt>
                            <dd class="col-sm-8"><?= htmlspecialchars($equipo['telefono_contacto_alt'] ?: '-'); ?></dd>

                            <dt class="col-sm-4">Estado de inscripción</dt>
                            <dd class="col-sm-8">
                                <span class="badge bg-<?= $coloresEstado[$equipo['estado_inscripcion']] ?? 'secondary' ?>">
                                    <?= htmlspecialchars($equipo['estado_inscripcion']); ?>
                                </span>
                            </dd>

                            <dt class="col-sm-4">Torneo</dt>
                            <dd class="col-sm-8">#<?= htmlspecialchars($equipo['id_torneo']); ?></dd>
                        </dl>
                    </div>
                </div>

                <?php if ($equipo['estado_inscripcion'] === 'PENDIENTE'): ?>
                    <div class="alert alert-warning mt-4 mb-0" role="alert">
                        Tu equipo está pendiente de aprobación por la organización.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Próximos partidos -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Próximos partidos</h2>
            <a href="/rivora/views/partidos/index.php" class="btn btn-sm btn-outline-light">Ver todos</a>
        </div>
        <div class="card-body p-0">
            <?php if (empty($partidos)): ?>
                <div class="text-center text-muted py-5">
                    <p class="mb-1 fw-semibold">Aún no hay partidos asignados</p>
                    <p class="small mb-0">Cuando se publique el calendario, tus próximos encuentros aparecerán aquí.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Fecha</th>
                                <th>Jornada</th>
                                <th>Rival</th>
                                <th>Condición</th>
                                <th>Instalación</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($partidos as $partido): ?>
                            <?php
                            $esLocal = (int) $partido['id_equipo_local'] === (int) $equipo['id_equipo'];
                            $rival = $esLocal ? $partido['nombre_visitante'] : $partido['nombre_local'];
                            $fechaPartido = date('d/m/Y H:i', strtotime($partido['fecha_hora']));
                            ?>
                            <tr>
                                <td class="text-nowrap"><?= htmlspecialchars($fechaPartido); ?></td>
                                <td><?= htmlspecialchars($partido['numero_jornada'] ?? '-'); ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($rival); ?></td>
                                <td>
                                    <span class="badge bg-<?= $esLocal ? 'primary' : 'secondary' ?>">
                                        <?= $esLocal ? 'Local' : 'Visitante'; ?>
                                    </span>
                                </td>
                                <td>
                                    <?= htmlspecialchars($partido['nombre_recinto'] ?? '-'); ?>
                                    <?php if (!empty($partido['pista'])): ?>
                                        <span class="text-muted small">(<?= htmlspecialchars($partido['pista']); ?>)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
