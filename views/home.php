<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Estadisticas.php';

$actividad = [
    'total_equipos' => 0,
    'partidos_jugados' => 0,
    'total_goles' => 0
];

try {
    $datosActividad = (new Estadisticas())->obtenerEstadisticas();
    $actividad['total_equipos'] = (int) ($datosActividad['total_equipos'] ?? 0);
    $actividad['partidos_jugados'] = (int) ($datosActividad['partidos_jugados'] ?? 0);
    $actividad['total_goles'] = (int) ($datosActividad['total_goles'] ?? 0);
} catch (Throwable $e) {
    // Si la base de datos no está disponible se muestran los contadores a 0.
}

require_once __DIR__ . '/layouts/header.php';
?>

<!-- Hero -->
<section class="rivora-hero text-center text-white rounded-4 px-3 px-md-5 py-5 mb-5">
    <img src="/rivora/assets/img/LogoRivora.jpg" alt="Logo de RIVORA" class="rivora-hero-logo mb-3">
    <h1 class="display-3 fw-bold text-white mb-2">RIVORA</h1>
    <p class="rivora-hero-slogan mb-3">La nueva forma de vivir tu liga</p>
    <p class="lead rivora-hero-text mx-auto mb-4">
        La plataforma para gestionar torneos, actas digitales, clasificaciones y estadísticas en tiempo real.
    </p>
    <div class="d-flex flex-wrap justify-content-center gap-3">
        <a href="/rivora/views/liga/index.php" class="btn btn-rivora btn-lg px-4">Explorar la Liga</a>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="/rivora/views/auth/login.php" class="btn btn-outline-light btn-lg px-4">Iniciar sesión</a>
        <?php elseif (esAdmin()): ?>
            <a href="/rivora/views/equipos/index.php" class="btn btn-outline-light btn-lg px-4">Gestionar equipos</a>
        <?php elseif (tieneRol(['DELEGADO'])): ?>
            <a href="/rivora/views/delegado/panel.php" class="btn btn-outline-light btn-lg px-4">Panel delegado</a>
        <?php elseif (tieneRol(['ARBITRO'])): ?>
            <a href="/rivora/views/partidos/index.php" class="btn btn-outline-light btn-lg px-4">Zona árbitro</a>
        <?php endif; ?>
    </div>
</section>

<!-- Funcionalidades -->
<section class="mb-5">
    <div class="text-center mb-4">
        <h2 class="h2 mb-2">¿Qué ofrece RIVORA?</h2>
        <p class="text-muted mb-0">Todo lo necesario para organizar tu competición desde un solo lugar.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body p-4">
                    <div class="rivora-feature-icon mb-3" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18"></path>
                            <rect x="7" y="11" width="3" height="7"></rect>
                            <rect x="12" y="7" width="3" height="11"></rect>
                            <rect x="17" y="4" width="3" height="14"></rect>
                        </svg>
                    </div>
                    <h3 class="h5 mb-2">Clasificación y Estadísticas</h3>
                    <p class="text-muted mb-0">
                        Tablas automáticas, diferencias de goles y seguimiento al instante.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body p-4">
                    <div class="rivora-feature-icon mb-3" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                            <path d="M8 15h3"></path>
                        </svg>
                    </div>
                    <h3 class="h5 mb-2">Partidos y Actas Digitales</h3>
                    <p class="text-muted mb-0">
                        Calendario, resultados y actualización inmediata desde cualquier dispositivo.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body p-4">
                    <div class="rivora-feature-icon mb-3" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <h3 class="h5 mb-2">Gestión por Roles</h3>
                    <p class="text-muted mb-0">
                        Acceso organizado para administradores, delegados y árbitros.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Franja rápida de actividad -->
<section class="rivora-activity card shadow-sm border-0 mb-4">
    <div class="card-body d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 py-3 px-4">
        <div class="d-flex flex-wrap gap-4">
            <div class="rivora-activity-item">
                <span class="rivora-activity-number"><?= $actividad['total_equipos']; ?></span>
                <span class="rivora-activity-label">Equipos aprobados</span>
            </div>
            <div class="rivora-activity-item">
                <span class="rivora-activity-number"><?= $actividad['partidos_jugados']; ?></span>
                <span class="rivora-activity-label">Partidos jugados</span>
            </div>
            <div class="rivora-activity-item">
                <span class="rivora-activity-number"><?= $actividad['total_goles']; ?></span>
                <span class="rivora-activity-label">Goles marcados</span>
            </div>
        </div>
        <a href="/rivora/views/liga/index.php" class="small fw-semibold text-decoration-none rivora-activity-link">
            Ver la liga &rarr;
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>
