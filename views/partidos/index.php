<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Partido.php';

requerirLogin();

$partidoModel = new Partido();
$partidos = $partidoModel->obtenerTodosConDetalles();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partidos - RIVORA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Partidos</h1>
        <div>
            <a href="/rivora/index.php" class="btn btn-outline-secondary me-2">Volver al inicio</a>
            <?php if (esAdmin()): ?>
                <a href="/rivora/views/partidos/crear.php" class="btn btn-primary">+ Nuevo Partido</a>
            <?php endif; ?>
            <a href="/rivora/logout.php" class="btn btn-outline-danger ms-2">Cerrar sesión</a>
        </div>
    </div>

    <!-- Mensajes flash -->
    <?php if (isset($_SESSION['success_partido'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['success_partido']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success_partido']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_partido'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error_partido']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_partido']); ?>
    <?php endif; ?>

    <div class="row g-2 mb-3">
        <div class="col-md-4">
            <select id="filtroEstado" class="form-select">
                <option value="">Filtrar por estado (Todos)</option>
                <option value="PROGRAMADO">Programado</option>
                <option value="FINALIZADO">Finalizado</option>
            </select>
        </div>
    </div>

    <!-- Tabla de partidos -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Fecha</th>
                            <th>Local</th>
                            <th class="text-center">Marcador</th>
                            <th>Visitante</th>
                            <th>Lugar</th>
                            <th>Árbitro</th>
                            <th>Estado</th>
                            <?php if (esAdmin() || tieneRol(['ARBITRO'])): ?>
                                <th class="text-end">Acciones</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($partidos)): ?>
                        <tr>
                            <td colspan="<?= (esAdmin() || tieneRol(['ARBITRO'])) ? 8 : 7 ?>" class="text-center py-4 text-muted">
                                No hay partidos registrados todavía.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($partidos as $partido): ?>
                            <?php
                            $estadoMostrado = $partido['estado'] === 'ACTA_CERRADA' ? 'FINALIZADO' : $partido['estado'];
                            $esFinalizado = in_array($partido['estado'], ['FINALIZADO', 'ACTA_CERRADA'], true);
                            $fechaPartido = date('d/m/Y H:i', strtotime($partido['fecha_hora']));
                            $marcador = ($esFinalizado && $partido['goles_local'] !== null && $partido['goles_visitante'] !== null)
                                ? (int) $partido['goles_local'] . ' - ' . (int) $partido['goles_visitante']
                                : null;
                            $tieneEscudoLocal = !empty($partido['escudo_local']) && $partido['escudo_local'] !== 'default.png';
                            $tieneEscudoVisitante = !empty($partido['escudo_visitante']) && $partido['escudo_visitante'] !== 'default.png';
                            ?>
                            <tr class="fila-partido" data-estado="<?= htmlspecialchars($estadoMostrado) ?>">
                                <td class="text-nowrap"><?= htmlspecialchars($fechaPartido) ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if ($tieneEscudoLocal): ?>
                                            <img src="<?= htmlspecialchars($partido['escudo_local']); ?>"
                                                alt="Escudo de <?= htmlspecialchars($partido['nombre_local']); ?>"
                                                style="width: 32px; height: 32px; object-fit: cover; border-radius: 50%;">
                                        <?php else: ?>
                                            <span class="d-inline-flex align-items-center justify-content-center bg-secondary bg-opacity-25 rounded-circle"
                                                style="width: 32px; height: 32px;">
                                                <span class="small fw-bold text-secondary">
                                                    <?= htmlspecialchars(mb_strtoupper(mb_substr($partido['nombre_local'], 0, 1))); ?>
                                                </span>
                                            </span>
                                        <?php endif; ?>
                                        <span class="fw-semibold"><?= htmlspecialchars($partido['nombre_local']); ?></span>
                                    </div>
                                </td>
                                <td class="text-center fw-bold text-nowrap">
                                    <?php if ($marcador !== null): ?>
                                        <?= htmlspecialchars($marcador); ?>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if ($tieneEscudoVisitante): ?>
                                            <img src="<?= htmlspecialchars($partido['escudo_visitante']); ?>"
                                                alt="Escudo de <?= htmlspecialchars($partido['nombre_visitante']); ?>"
                                                style="width: 32px; height: 32px; object-fit: cover; border-radius: 50%;">
                                        <?php else: ?>
                                            <span class="d-inline-flex align-items-center justify-content-center bg-secondary bg-opacity-25 rounded-circle"
                                                style="width: 32px; height: 32px;">
                                                <span class="small fw-bold text-secondary">
                                                    <?= htmlspecialchars(mb_strtoupper(mb_substr($partido['nombre_visitante'], 0, 1))); ?>
                                                </span>
                                            </span>
                                        <?php endif; ?>
                                        <span class="fw-semibold"><?= htmlspecialchars($partido['nombre_visitante']); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <?= htmlspecialchars($partido['nombre_recinto'] ?? '-'); ?>
                                    <?php if (!empty($partido['pista'])): ?>
                                        <span class="text-muted small">(<?= htmlspecialchars($partido['pista']); ?>)</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($partido['nombre_arbitro'] ?? 'Sin asignar'); ?></td>
                                <td>
                                    <span class="badge bg-<?= $estadoMostrado === 'FINALIZADO' ? 'success' : ($estadoMostrado === 'APLAZADO' ? 'secondary' : 'warning text-dark') ?>">
                                        <?= htmlspecialchars($estadoMostrado); ?>
                                    </span>
                                </td>

                                <?php if (esAdmin() || tieneRol(['ARBITRO'])): ?>
                                    <td class="text-end text-nowrap">
                                        <a href="/rivora/views/partidos/resultado.php?id=<?= $partido['id_partido'] ?>"
                                            class="btn btn-sm btn-warning">Editar resultado</a>
                                        <?php if (esAdmin()): ?>
                                            <a href="/rivora/controllers/PartidoController.php?action=eliminar&id=<?= $partido['id_partido'] ?>"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('¿Seguro que quieres eliminar este partido?');">
                                                Eliminar
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const filtroEstado = document.getElementById('filtroEstado');
    const filas = document.querySelectorAll('.fila-partido');

    function filtrarPartidos() {
        const estadoSeleccionado = filtroEstado.value.toUpperCase();

        filas.forEach(fila => {
            const estadoPartido = fila.getAttribute('data-estado');

            if (estadoSeleccionado === '' || estadoPartido === estadoSeleccionado) {
                fila.style.display = '';
            } else {
                fila.style.display = 'none';
            }
        });
    }

    filtroEstado.addEventListener('change', filtrarPartidos);
</script>
</body>
</html>
