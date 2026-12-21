<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Partido.php';

requerirRol(['ADMIN', 'ARBITRO']);

$partidoModel = new Partido();
$id_partido = (int) ($_GET['id'] ?? 0);
$partido = $partidoModel->obtenerPorIdConDetalles($id_partido);

if (!$partido) {
    $_SESSION['error_partido'] = "El partido indicado no existe.";
    header("Location: /rivora/views/partidos/index.php");
    exit();
}

$esFinalizado = in_array($partido['estado'], ['FINALIZADO', 'ACTA_CERRADA'], true);
$estadoMostrado = $partido['estado'] === 'ACTA_CERRADA' ? 'FINALIZADO' : $partido['estado'];
$fechaPartido = date('d/m/Y H:i', strtotime($partido['fecha_hora']));
$golesLocal = $esFinalizado ? $partido['goles_local'] : '';
$golesVisitante = $esFinalizado ? $partido['goles_visitante'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Resultado - RIVORA</title>
    <?php require_once __DIR__ . '/../layouts/head_assets.php'; ?>
</head>
<body class="bg-light">

<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h1 class="h5 mb-0">Registrar Resultado</h1>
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

                    <!-- Resumen del partido -->
                    <div class="border rounded p-3 mb-4 bg-white">
                        <div class="row text-center align-items-center g-2">
                            <div class="col">
                                <div class="fw-bold"><?= htmlspecialchars($partido['nombre_local']); ?></div>
                                <div class="text-muted small">Local</div>
                            </div>
                            <div class="col-auto">
                                <span class="h5 mb-0 text-muted">vs</span>
                            </div>
                            <div class="col">
                                <div class="fw-bold"><?= htmlspecialchars($partido['nombre_visitante']); ?></div>
                                <div class="text-muted small">Visitante</div>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small"><strong>Fecha:</strong> <?= htmlspecialchars($fechaPartido); ?></span>
                            <span class="badge bg-<?= $estadoMostrado === 'FINALIZADO' ? 'success' : 'warning text-dark' ?>">
                                <?= htmlspecialchars($estadoMostrado); ?>
                            </span>
                        </div>
                        <div class="small mb-1">
                            <strong>Jornada:</strong>
                            <?= htmlspecialchars($partido['numero_jornada'] ? 'Jornada ' . $partido['numero_jornada'] : '-'); ?>
                        </div>
                        <div class="small mb-1">
                            <strong>Instalación:</strong>
                            <?= htmlspecialchars($partido['nombre_recinto'] ?? '-'); ?>
                            <?php if (!empty($partido['pista'])): ?>
                                (<?= htmlspecialchars($partido['pista']); ?>)
                            <?php endif; ?>
                        </div>
                        <div class="small">
                            <strong>Árbitro:</strong>
                            <?= htmlspecialchars($partido['nombre_arbitro'] ?? 'Sin asignar'); ?>
                        </div>
                    </div>

                    <?php if ($esFinalizado): ?>
                        <div class="alert alert-info" role="alert">
                            Este partido ya está marcado como FINALIZADO. Puedes corregir el resultado si es necesario.
                        </div>
                    <?php endif; ?>

                    <form action="/rivora/controllers/PartidoController.php" method="POST">
                        <input type="hidden" name="action" value="resultado">
                        <input type="hidden" name="id_partido" value="<?= htmlspecialchars($partido['id_partido']); ?>">

                        <div class="row g-3 mb-4">
                            <div class="col-md-5">
                                <label for="goles_local" class="form-label">
                                    Goles de <?= htmlspecialchars($partido['nombre_local']); ?> *
                                </label>
                                <input type="number" class="form-control" id="goles_local" name="goles_local"
                                    min="0" value="<?= htmlspecialchars($golesLocal); ?>" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-center justify-content-center">
                                <span class="h4 mb-0 text-muted">-</span>
                            </div>
                            <div class="col-md-5">
                                <label for="goles_visitante" class="form-label">
                                    Goles de <?= htmlspecialchars($partido['nombre_visitante']); ?> *
                                </label>
                                <input type="number" class="form-control" id="goles_visitante" name="goles_visitante"
                                    min="0" value="<?= htmlspecialchars($golesVisitante); ?>" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/rivora/views/partidos/index.php" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-success">Guardar Resultado y Finalizar</button>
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
