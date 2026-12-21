<?php require_once __DIR__ . '/layouts/header.php'; ?>

<div class="text-center py-5">
    <h1 class="display-5 fw-bold mb-3">Bienvenido a RIVORA</h1>
    <p class="lead text-muted">La plataforma de gestión de ligas locales más completa.</p>
</div>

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