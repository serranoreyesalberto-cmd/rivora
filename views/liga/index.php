<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Liga.php';
require_once __DIR__ . '/../../models/Torneo.php';

requerirLogin();

$ligaModel = new Liga();
$datos = $ligaModel->obtenerResumen();

$torneoModel = new Torneo();
$torneos = $torneoModel->obtenerTodos();
$torneo = $torneos[0] ?? null;

$hayEquipos = !empty($datos['equipos']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liga - RIVORA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Liga</h1>
        <div>
            <a href="/rivora/index.php" class="btn btn-outline-secondary me-2">Volver al inicio</a>
            <a href="/rivora/logout.php" class="btn btn-outline-danger">Cerrar sesión</a>
        </div>
    </div>

    <!-- Cabecera de la competición -->
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
            <div>
                <h2 class="h3 mb-1">Liga RIVORA</h2>
                <?php if ($torneo): ?>
                    <p class="text-muted mb-1">
                        <?= htmlspecialchars($torneo['nombre']); ?> · Temporada <?= htmlspecialchars($torneo['temporada']); ?>
                    </p>
                <?php endif; ?>
                <p class="text-muted mb-0 small">Resumen principal de la competición.</p>
            </div>
            <div class="d-flex flex-wrap gap-3">
                <div class="border rounded px-4 py-3 text-center bg-light">
                    <div class="fs-4 fw-bold"><?= (int) $datos['total_equipos']; ?></div>
                    <div class="small text-muted text-uppercase fw-semibold">Equipos</div>
                </div>
                <div class="border rounded px-4 py-3 text-center bg-light">
                    <div class="fs-4 fw-bold"><?= (int) $datos['partidos_jugados']; ?></div>
                    <div class="small text-muted text-uppercase fw-semibold">Jugados</div>
                </div>
                <div class="border rounded px-4 py-3 text-center bg-light">
                    <div class="fs-4 fw-bold"><?= (int) $datos['partidos_pendientes']; ?></div>
                    <div class="small text-muted text-uppercase fw-semibold">Pendientes</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top 5 clasificación -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h2 class="h5 mb-0">Clasificación · Top 5</h2>
            <a href="/rivora/views/clasificacion/index.php" class="btn btn-sm btn-outline-light">Ver clasificación completa</a>
        </div>
        <div class="card-body p-0">
            <?php if (empty($datos['top5'])): ?>
                <div class="text-center text-muted py-4">
                    Todavía no hay equipos aprobados para mostrar en la clasificación.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-striped mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">POS</th>
                                <th></th>
                                <th>Equipo</th>
                                <th class="text-center">PJ</th>
                                <th class="text-center">DG</th>
                                <th class="text-center">PTS</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($datos['top5'] as $fila): ?>
                            <?php
                            $esLider = $datos['partidos_jugados'] > 0 && $fila['posicion'] === 1;
                            $tieneEscudo = !empty($fila['escudo_url']) && $fila['escudo_url'] !== 'default.png';
                            $dgMostrada = ($fila['dg'] > 0 ? '+' : '') . $fila['dg'];
                            ?>
                            <tr class="<?= $esLider ? 'table-success' : '' ?>">
                                <td class="text-center fw-bold">
                                    <?php if ($esLider): ?>
                                        <span class="badge bg-warning text-dark"><?= $fila['posicion']; ?></span>
                                    <?php else: ?>
                                        <?= $fila['posicion']; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($tieneEscudo): ?>
                                        <img src="<?= htmlspecialchars($fila['escudo_url']); ?>"
                                            alt="Escudo de <?= htmlspecialchars($fila['nombre_equipo']); ?>"
                                            style="width: 28px; height: 28px; object-fit: cover; border-radius: 50%;">
                                    <?php else: ?>
                                        <span class="d-inline-flex align-items-center justify-content-center bg-secondary bg-opacity-25 rounded-circle"
                                            style="width: 28px; height: 28px;">
                                            <span class="small fw-bold text-secondary">
                                                <?= htmlspecialchars(mb_strtoupper(mb_substr($fila['nombre_equipo'], 0, 1))); ?>
                                            </span>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars($fila['nombre_equipo']); ?></td>
                                <td class="text-center"><?= (int) $fila['pj']; ?></td>
                                <td class="text-center fw-semibold"><?= htmlspecialchars($dgMostrada); ?></td>
                                <td class="text-center fw-bold text-primary"><?= (int) $fila['pts']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Últimos resultados y próximos partidos -->
    <div class="row g-4 mb-3">
        <!-- Últimos resultados -->
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <h2 class="h5 mb-0">Últimos resultados</h2>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($datos['resultados'])): ?>
                        <div class="text-center text-muted py-5">
                            Aún no hay resultados registrados.
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($datos['resultados'] as $partido): ?>
                                <?php
                                $fechaPartido = date('d/m/Y H:i', strtotime($partido['fecha_hora']));
                                $escudoLocal = !empty($partido['escudo_local']) && $partido['escudo_local'] !== 'default.png';
                                $escudoVisitante = !empty($partido['escudo_visitante']) && $partido['escudo_visitante'] !== 'default.png';
                                $lugar = trim(($partido['nombre_recinto'] ?? '') . (!empty($partido['pista']) ? ' (' . $partido['pista'] . ')' : ''));
                                ?>
                                <div class="list-group-item py-3">
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <div class="d-flex align-items-center gap-2 flex-fill">
                                            <?php if ($escudoLocal): ?>
                                                <img src="<?= htmlspecialchars($partido['escudo_local']); ?>"
                                                    alt="Escudo de <?= htmlspecialchars($partido['nombre_local']); ?>"
                                                    style="width: 24px; height: 24px; object-fit: cover; border-radius: 50%;">
                                            <?php endif; ?>
                                            <span class="small fw-semibold"><?= htmlspecialchars($partido['nombre_local']); ?></span>
                                        </div>
                                        <div class="fw-bold text-nowrap">
                                            <?= (int) $partido['goles_local']; ?> - <?= (int) $partido['goles_visitante']; ?>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-end gap-2 flex-fill text-end">
                                            <span class="small fw-semibold"><?= htmlspecialchars($partido['nombre_visitante']); ?></span>
                                            <?php if ($escudoVisitante): ?>
                                                <img src="<?= htmlspecialchars($partido['escudo_visitante']); ?>"
                                                    alt="Escudo de <?= htmlspecialchars($partido['nombre_visitante']); ?>"
                                                    style="width: 24px; height: 24px; object-fit: cover; border-radius: 50%;">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="text-muted small mt-2 text-center">
                                        <?= htmlspecialchars($fechaPartido); ?>
                                        <?php if ($lugar !== ''): ?> · <?= htmlspecialchars($lugar); ?><?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Próximos partidos -->
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <h2 class="h5 mb-0">Próximos partidos</h2>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($datos['proximos'])): ?>
                        <div class="text-center text-muted py-5">
                            Aún no hay partidos programados.
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($datos['proximos'] as $partido): ?>
                                <?php
                                $fechaPartido = date('d/m/Y H:i', strtotime($partido['fecha_hora']));
                                $escudoLocal = !empty($partido['escudo_local']) && $partido['escudo_local'] !== 'default.png';
                                $escudoVisitante = !empty($partido['escudo_visitante']) && $partido['escudo_visitante'] !== 'default.png';
                                $lugar = trim(($partido['nombre_recinto'] ?? '') . (!empty($partido['pista']) ? ' (' . $partido['pista'] . ')' : ''));
                                ?>
                                <div class="list-group-item py-3">
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <div class="d-flex align-items-center gap-2 flex-fill">
                                            <?php if ($escudoLocal): ?>
                                                <img src="<?= htmlspecialchars($partido['escudo_local']); ?>"
                                                    alt="Escudo de <?= htmlspecialchars($partido['nombre_local']); ?>"
                                                    style="width: 24px; height: 24px; object-fit: cover; border-radius: 50%;">
                                            <?php endif; ?>
                                            <span class="small fw-semibold"><?= htmlspecialchars($partido['nombre_local']); ?></span>
                                        </div>
                                        <div class="badge bg-warning text-dark text-nowrap">Programado</div>
                                        <div class="d-flex align-items-center justify-content-end gap-2 flex-fill text-end">
                                            <span class="small fw-semibold"><?= htmlspecialchars($partido['nombre_visitante']); ?></span>
                                            <?php if ($escudoVisitante): ?>
                                                <img src="<?= htmlspecialchars($partido['escudo_visitante']); ?>"
                                                    alt="Escudo de <?= htmlspecialchars($partido['nombre_visitante']); ?>"
                                                    style="width: 24px; height: 24px; object-fit: cover; border-radius: 50%;">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="text-muted small mt-2 text-center">
                                        <?= htmlspecialchars($fechaPartido); ?>
                                        <?php if ($lugar !== ''): ?> · <?= htmlspecialchars($lugar); ?><?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="text-end mb-4">
        <a href="/rivora/views/partidos/index.php" class="btn btn-outline-primary">Ver todos los partidos</a>
    </div>

    <!-- Equipos participantes -->
    <h2 class="h5 mb-3">Equipos participantes</h2>
    <?php if (!$hayEquipos): ?>
        <div class="alert alert-info" role="alert">
            Todavía no hay equipos aprobados participando en la liga.
        </div>
    <?php else: ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
            <?php foreach ($datos['equipos'] as $equipo): ?>
                <?php $tieneEscudo = !empty($equipo['escudo_url']) && $equipo['escudo_url'] !== 'default.png'; ?>
                <div class="col">
                    <div class="card shadow-sm h-100 text-center">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center gap-2 py-4">
                            <?php if ($tieneEscudo): ?>
                                <img src="<?= htmlspecialchars($equipo['escudo_url']); ?>"
                                    alt="Escudo de <?= htmlspecialchars($equipo['nombre_equipo']); ?>"
                                    style="width: 64px; height: 64px; object-fit: cover; border-radius: 50%;">
                            <?php else: ?>
                                <span class="d-inline-flex align-items-center justify-content-center bg-secondary bg-opacity-25 rounded-circle"
                                    style="width: 64px; height: 64px;">
                                    <span class="fs-4 fw-bold text-secondary">
                                        <?= htmlspecialchars(mb_strtoupper(mb_substr($equipo['nombre_equipo'], 0, 1))); ?>
                                    </span>
                                </span>
                            <?php endif; ?>
                            <div class="fw-semibold"><?= htmlspecialchars($equipo['nombre_equipo']); ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
