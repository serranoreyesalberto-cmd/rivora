<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Clasificacion.php';

requerirLogin();

$clasificacionModel = new Clasificacion();
$resultado = $clasificacionModel->obtenerClasificacion();
$tabla = $resultado['tabla'];
$partidosFinalizados = $resultado['partidos_finalizados'];
$hayDatos = $partidosFinalizados > 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clasificación - RIVORA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Clasificación</h1>
        <div>
            <a href="/rivora/index.php" class="btn btn-outline-secondary me-2">Volver al inicio</a>
            <a href="/rivora/logout.php" class="btn btn-outline-danger">Cerrar sesión</a>
        </div>
    </div>

    <?php if (empty($tabla)): ?>
        <div class="alert alert-warning" role="alert">
            Todavía no hay equipos aprobados para mostrar en la clasificación.
        </div>
    <?php else: ?>
        <?php if (!$hayDatos): ?>
            <div class="alert alert-info" role="alert">
                Aún no hay partidos finalizados. La clasificación se calculará automáticamente cuando se registren resultados.
            </div>
        <?php endif; ?>

        <!-- Tabla de clasificación -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center">Pos</th>
                                <th>Equipo</th>
                                <th class="text-center">PJ</th>
                                <th class="text-center">PG</th>
                                <th class="text-center">PE</th>
                                <th class="text-center">PP</th>
                                <th class="text-center">GF</th>
                                <th class="text-center">GC</th>
                                <th class="text-center">DG</th>
                                <th class="text-center">PTS</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($tabla as $fila): ?>
                            <?php
                            $esLider = $hayDatos && $fila['posicion'] === 1;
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
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if ($tieneEscudo): ?>
                                            <img src="<?= htmlspecialchars($fila['escudo_url']); ?>"
                                                alt="Escudo de <?= htmlspecialchars($fila['nombre_equipo']); ?>"
                                                style="width: 32px; height: 32px; object-fit: cover; border-radius: 50%;">
                                        <?php else: ?>
                                            <span class="d-inline-flex align-items-center justify-content-center bg-secondary bg-opacity-25 rounded-circle"
                                                style="width: 32px; height: 32px;">
                                                <span class="small fw-bold text-secondary">
                                                    <?= htmlspecialchars(mb_strtoupper(mb_substr($fila['nombre_equipo'], 0, 1))); ?>
                                                </span>
                                            </span>
                                        <?php endif; ?>
                                        <span class="fw-semibold"><?= htmlspecialchars($fila['nombre_equipo']); ?></span>
                                        <?php if ($esLider): ?>
                                            <span class="badge bg-warning text-dark">Líder</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="text-center"><?= $fila['pj']; ?></td>
                                <td class="text-center"><?= $fila['pg']; ?></td>
                                <td class="text-center"><?= $fila['pe']; ?></td>
                                <td class="text-center"><?= $fila['pp']; ?></td>
                                <td class="text-center"><?= $fila['gf']; ?></td>
                                <td class="text-center"><?= $fila['gc']; ?></td>
                                <td class="text-center fw-semibold"><?= htmlspecialchars($dgMostrada); ?></td>
                                <td class="text-center fw-bold text-primary fs-5"><?= $fila['pts']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
