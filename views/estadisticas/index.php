<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Estadisticas.php';

requerirLogin();

$estadisticasModel = new Estadisticas();
$datos = $estadisticasModel->obtenerEstadisticas();

$hayPartidos = $datos['partidos_jugados'] > 0;

$maxGf = 0;
foreach ($datos['rendimiento'] as $fila) {
    if ($fila['gf'] > $maxGf) {
        $maxGf = $fila['gf'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas - RIVORA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Estadísticas</h1>
        <div>
            <a href="/rivora/index.php" class="btn btn-outline-secondary me-2">Volver al inicio</a>
            <a href="/rivora/logout.php" class="btn btn-outline-danger">Cerrar sesión</a>
        </div>
    </div>

    <?php if (!$hayPartidos): ?>
        <div class="alert alert-info" role="alert">
            Aún no hay partidos finalizados. Las estadísticas se actualizarán automáticamente cuando se registren resultados.
        </div>
    <?php endif; ?>

    <!-- Tarjetas resumen (KPIs) -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 mb-4">
        <div class="col">
            <div class="card shadow-sm h-100 border-top border-4 border-primary">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold">Equipos aprobados</div>
                    <div class="display-6 fw-bold"><?= (int) $datos['total_equipos']; ?></div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card shadow-sm h-100 border-top border-4 border-success">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold">Partidos jugados</div>
                    <div class="display-6 fw-bold"><?= (int) $datos['partidos_jugados']; ?></div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card shadow-sm h-100 border-top border-4 border-warning">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold">Goles marcados</div>
                    <div class="display-6 fw-bold"><?= (int) $datos['total_goles']; ?></div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card shadow-sm h-100 border-top border-4 border-info">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-semibold">Media de goles / partido</div>
                    <div class="display-6 fw-bold"><?= htmlspecialchars(number_format($datos['media_goles'], 2, ',', '.')); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Destacados -->
    <h2 class="h5 mb-3">Destacados</h2>
    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <h3 class="h6 mb-0">Equipo más goleador</h3>
                </div>
                <div class="card-body d-flex align-items-center gap-3">
                    <?php if ($datos['mas_goleador']): ?>
                        <?php $goleador = $datos['mas_goleador']; ?>
                        <?php if (!empty($goleador['escudo_url']) && $goleador['escudo_url'] !== 'default.png'): ?>
                            <img src="<?= htmlspecialchars($goleador['escudo_url']); ?>"
                                alt="Escudo de <?= htmlspecialchars($goleador['nombre_equipo']); ?>"
                                style="width: 56px; height: 56px; object-fit: cover; border-radius: 50%;">
                        <?php else: ?>
                            <span class="d-inline-flex align-items-center justify-content-center bg-secondary bg-opacity-25 rounded-circle"
                                style="width: 56px; height: 56px;">
                                <span class="fs-5 fw-bold text-secondary">
                                    <?= htmlspecialchars(mb_strtoupper(mb_substr($goleador['nombre_equipo'], 0, 1))); ?>
                                </span>
                            </span>
                        <?php endif; ?>
                        <div>
                            <div class="fw-bold"><?= htmlspecialchars($goleador['nombre_equipo']); ?></div>
                            <div class="text-muted small"><?= (int) $goleador['gf']; ?> goles a favor</div>
                        </div>
                    <?php else: ?>
                        <span class="text-muted">Aún no hay datos suficientes.</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <h3 class="h6 mb-0">Equipo menos goleado</h3>
                </div>
                <div class="card-body d-flex align-items-center gap-3">
                    <?php if ($datos['menos_goleado']): ?>
                        <?php $menosGoleado = $datos['menos_goleado']; ?>
                        <?php if (!empty($menosGoleado['escudo_url']) && $menosGoleado['escudo_url'] !== 'default.png'): ?>
                            <img src="<?= htmlspecialchars($menosGoleado['escudo_url']); ?>"
                                alt="Escudo de <?= htmlspecialchars($menosGoleado['nombre_equipo']); ?>"
                                style="width: 56px; height: 56px; object-fit: cover; border-radius: 50%;">
                        <?php else: ?>
                            <span class="d-inline-flex align-items-center justify-content-center bg-secondary bg-opacity-25 rounded-circle"
                                style="width: 56px; height: 56px;">
                                <span class="fs-5 fw-bold text-secondary">
                                    <?= htmlspecialchars(mb_strtoupper(mb_substr($menosGoleado['nombre_equipo'], 0, 1))); ?>
                                </span>
                            </span>
                        <?php endif; ?>
                        <div>
                            <div class="fw-bold"><?= htmlspecialchars($menosGoleado['nombre_equipo']); ?></div>
                            <div class="text-muted small"><?= (int) $menosGoleado['gc']; ?> goles en contra en <?= (int) $menosGoleado['pj']; ?> partidos</div>
                        </div>
                    <?php else: ?>
                        <span class="text-muted">Aún no hay datos suficientes.</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <h3 class="h6 mb-0">Mayor goleada</h3>
                </div>
                <div class="card-body">
                    <?php if ($datos['mayor_goleada']): ?>
                        <?php $goleada = $datos['mayor_goleada']; ?>
                        <div class="d-flex justify-content-between align-items-center gap-2 text-center">
                            <div class="flex-fill">
                                <div class="small fw-semibold"><?= htmlspecialchars($goleada['nombre_local']); ?></div>
                                <div class="text-muted small">Local</div>
                            </div>
                            <div class="fw-bold fs-4 text-nowrap">
                                <?= (int) $goleada['goles_local']; ?> - <?= (int) $goleada['goles_visitante']; ?>
                            </div>
                            <div class="flex-fill">
                                <div class="small fw-semibold"><?= htmlspecialchars($goleada['nombre_visitante']); ?></div>
                                <div class="text-muted small">Visitante</div>
                            </div>
                        </div>
                        <div class="text-muted small mt-2 text-center">
                            <?= htmlspecialchars(date('d/m/Y', strtotime($goleada['fecha_hora']))); ?>
                            · Diferencia de <?= (int) $goleada['diferencia']; ?> goles
                        </div>
                    <?php else: ?>
                        <span class="text-muted">Aún no hay partidos finalizados.</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Rendimiento: goles a favor por equipo -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h2 class="h5 mb-0">Goles a favor por equipo</h2>
        </div>
        <div class="card-body p-0">
            <?php if (empty($datos['rendimiento'])): ?>
                <div class="text-center text-muted py-4">
                    No hay equipos aprobados todavía.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Equipo</th>
                                <th class="text-center">PJ</th>
                                <th style="min-width: 220px;">Goles a favor</th>
                                <th class="text-center">GC</th>
                                <th class="text-center">DG</th>
                                <th class="text-center">PTS</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($datos['rendimiento'] as $fila): ?>
                            <?php
                            $porcentaje = $maxGf > 0 ? round(($fila['gf'] / $maxGf) * 100) : 0;
                            $dgMostrada = ($fila['dg'] > 0 ? '+' : '') . $fila['dg'];
                            $tieneEscudo = !empty($fila['escudo_url']) && $fila['escudo_url'] !== 'default.png';
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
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
                                        <span class="fw-semibold"><?= htmlspecialchars($fila['nombre_equipo']); ?></span>
                                    </div>
                                </td>
                                <td class="text-center"><?= (int) $fila['pj']; ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 10px;">
                                            <div class="progress-bar bg-primary" role="progressbar"
                                                style="width: <?= $porcentaje; ?>%;"
                                                aria-valuenow="<?= (int) $fila['gf']; ?>"
                                                aria-valuemin="0"
                                                aria-valuemax="<?= (int) ($maxGf > 0 ? $maxGf : 1); ?>"></div>
                                        </div>
                                        <span class="fw-semibold" style="min-width: 2rem; text-align: right;"><?= (int) $fila['gf']; ?></span>
                                    </div>
                                </td>
                                <td class="text-center"><?= (int) $fila['gc']; ?></td>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
