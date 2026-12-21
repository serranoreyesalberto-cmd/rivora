<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="text-center py-5">
    <h1 class="display-5 fw-bold mb-3">Bienvenido a RIVORA</h1>
    <p class="lead text-muted">La plataforma de gestión de ligas locales más completa.</p>
</div>

<?php if (esAdmin()): ?>
    <div class="container pb-4">
        <div class="card border-dark shadow-sm">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h2 class="h5 mb-1">Panel de administración</h2>
                    <p class="text-muted mb-0">Gestiona los equipos inscritos y aprueba las solicitudes pendientes.</p>
                </div>
                <a href="/rivora/views/equipos/index.php" class="btn btn-dark">Gestionar equipos</a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (tieneRol(['DELEGADO'])): ?>
    <div class="container pb-4">
        <div class="card border-primary shadow-sm">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h2 class="h5 mb-1">Panel del delegado</h2>
                    <p class="text-muted mb-0">Consulta la ficha de tu equipo y sus próximos partidos.</p>
                </div>
                <a href="/rivora/views/delegado/panel.php" class="btn btn-primary">Ir a mi panel</a>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="container pb-5">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Sedes y campos de juego</h5>
        </div>
        <div class="card-body">
            <div id="mapa-sedes" style="height: 350px; width: 100%; border-radius: 6px;"></div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>