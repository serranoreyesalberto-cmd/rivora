<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Equipo.php';

requerirLogin();

$equipoModel = new Equipo();
$equipos = $equipoModel->obtenerTodosConDelegado();

$badgeEstado = [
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
    <title>Gestión de Equipos - RIVORA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Equipos registrados</h1>
        <div>
            <a href="/rivora/index.php" class="btn btn-outline-secondary me-2">Volver al inicio</a>
            <a href="/rivora/views/equipos/crear.php" class="btn btn-primary">+ Nuevo Equipo</a>
            <a href="/rivora/logout.php" class="btn btn-outline-danger ms-2">Cerrar sesión</a>
        </div>
    </div>

    <!-- Mensajes flash -->
    <?php if (isset($_SESSION['success_equipo'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['success_equipo']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success_equipo']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_equipo'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error_equipo']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_equipo']); ?>
    <?php endif; ?>

    <div class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="text" id="buscador" class="form-control" placeholder="Buscar equipo por nombre...">
    </div>
    <div class="col-md-4">
        <select id="filtroEstado" class="form-select">
            <option value="">Filtrar por estado (Todos)</option>
            <option value="PENDIENTE">Pendiente</option>
            <option value="APROBADO">Aprobado</option>
            <option value="RECHAZADO">Rechazado</option>
        </select>
    </div>
</div>


    <!-- Tabla de equipos -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Escudo</th>
                            <th>Nombre del Equipo</th>
                            <th>Delegado</th>
                            <th>Equipación</th>
                            <th>Teléfono Alt.</th>
                            <th>Estado</th>
                            <th>ID Torneo</th>
                        <?php if (esAdmin()): ?>
                            <th class="text-end">Acciones</th>
                        <?php endif; ?>
                        </tr>
                    </thead>


                    <tbody>
                    <?php if (empty($equipos)): ?>
                        <tr>
                            <td colspan="<?= esAdmin() ? 9 : 8 ?>" class="text-center py-4 text-muted">
                                No hay equipos registrados todavía.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($equipos as $equipo): ?>
                            <tr class="fila-equipo" 
                                data-nombre="<?= strtolower(htmlspecialchars($equipo['nombre_equipo'])) ?>" 
                                data-estado="<?= strtoupper(htmlspecialchars($equipo['estado_inscripcion'])) ?>">

                                <td><?= htmlspecialchars($equipo['id_equipo']) ?></td>
                                <td>
                                    <?php if (!empty($equipo['escudo_url']) && $equipo['escudo_url'] !== 'default.png'): ?>
                                        <img src="<?= htmlspecialchars($equipo['escudo_url']); ?>" 
                                            alt="Escudo de <?= htmlspecialchars($equipo['nombre_equipo']); ?>" 
                                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%;">
                                    <?php else: ?>
                                        <span class="text-muted small">Sin escudo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars($equipo['nombre_equipo']) ?></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($equipo['nombre_delegado'] ?? 'Sin asignar'); ?></div>
                                    <?php if (!empty($equipo['email_delegado'])): ?>
                                        <div class="text-muted small"><?= htmlspecialchars($equipo['email_delegado']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($equipo['color_equipacion'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($equipo['telefono_contacto_alt'] ?? '-') ?></td>
                                <td>
                                    <span class="badge bg-<?= $badgeEstado[$equipo['estado_inscripcion']] ?? 'secondary' ?>">
                                        <?= htmlspecialchars($equipo['estado_inscripcion']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($equipo['id_torneo']) ?></td>

                                <?php if (esAdmin()): ?>
                                    <td class="text-end text-nowrap">
                                        <?php if (in_array($equipo['estado_inscripcion'], ['PENDIENTE', 'RECHAZADO'], true)): ?>
                                            <form action="/rivora/controllers/EquipoController.php" method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="aprobar">
                                                <input type="hidden" name="id_equipo" value="<?= $equipo['id_equipo'] ?>">
                                                <button type="submit" class="btn btn-sm btn-success">Aprobar</button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if (in_array($equipo['estado_inscripcion'], ['PENDIENTE', 'APROBADO'], true)): ?>
                                            <form action="/rivora/controllers/EquipoController.php" method="POST" class="d-inline"
                                                onsubmit="return confirm('¿Seguro que quieres rechazar el equipo <?= htmlspecialchars(addslashes($equipo['nombre_equipo'])) ?>?');">
                                                <input type="hidden" name="action" value="rechazar">
                                                <input type="hidden" name="id_equipo" value="<?= $equipo['id_equipo'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">Rechazar</button>
                                            </form>
                                        <?php endif; ?>

                                        <a href="/rivora/views/equipos/editar.php?id=<?= $equipo['id_equipo'] ?>" 
                                            class="btn btn-sm btn-warning">Editar</a>
                                        <a href="/rivora/controllers/EquipoController.php?action=eliminar&id=<?= $equipo['id_equipo'] ?>" 
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('¿Seguro que quieres eliminar el equipo <?= htmlspecialchars(addslashes($equipo['nombre_equipo'])) ?>?');">
                                            Eliminar
                                        </a>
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
    const buscador = document.getElementById('buscador');
    const filtroEstado = document.getElementById('filtroEstado');
    const filas = document.querySelectorAll('.fila-equipo');

    function filtrarEquipos() {
        const textoBusqueda = buscador.value.toLowerCase();
        const estadoSeleccionado = filtroEstado.value.toUpperCase();

        filas.forEach(fila => {
            const nombreEquipo = fila.getAttribute('data-nombre');
            const estadoEquipo = fila.getAttribute('data-estado');

            const coincideNombre = nombreEquipo.includes(textoBusqueda);
            const coincideEstado = estadoSeleccionado === '' || estadoEquipo === estadoSeleccionado;

            if (coincideNombre && coincideEstado) {
                fila.style.display = '';
            } else {
                fila.style.display = 'none';
            }
        });
    }

    buscador.addEventListener('input', filtrarEquipos);
    filtroEstado.addEventListener('change', filtrarEquipos);
</script>
</body>
</html>