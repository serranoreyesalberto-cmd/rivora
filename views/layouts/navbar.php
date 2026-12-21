<?php
require_once __DIR__ . '/../../config/auth.php';

$rutaActual = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '';
$inicioActivo = in_array($rutaActual, ['/rivora/', '/rivora/index.php', '/rivora/views/home.php'], true);
$navActivo = function ($prefijo) use ($rutaActual) {
    return $rutaActual === $prefijo || strpos($rutaActual, rtrim($prefijo, '/') . '/') === 0;
};
?>
<nav class="navbar navbar-expand-lg navbar-dark rivora-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/rivora/index.php">
            <img src="/rivora/assets/img/LogoRivora.jpg" alt="Logo de RIVORA" class="rivora-brand-logo">
            <span>RIVORA</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarRivora"
            aria-controls="navbarRivora" aria-expanded="false" aria-label="Abrir menú de navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarRivora">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link <?= $inicioActivo ? 'active' : '' ?>" href="/rivora/index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $navActivo('/rivora/views/liga') ? 'active' : '' ?>" href="/rivora/views/liga/index.php">Liga</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $navActivo('/rivora/views/clasificacion') ? 'active' : '' ?>" href="/rivora/views/clasificacion/index.php">Clasificación</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $navActivo('/rivora/views/partidos') ? 'active' : '' ?>" href="/rivora/views/partidos/index.php">Partidos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $navActivo('/rivora/views/estadisticas') ? 'active' : '' ?>" href="/rivora/views/estadisticas/index.php">Estadísticas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $navActivo('/rivora/views/contacto') ? 'active' : '' ?>" href="/rivora/views/contacto/index.php">Contacto</a>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (esAdmin()): ?>
                        <li class="nav-item">
                            <a class="nav-link rivora-role-link <?= $navActivo('/rivora/views/equipos') ? 'active' : '' ?>"
                                href="/rivora/views/equipos/index.php">Gestionar equipos</a>
                        </li>
                    <?php elseif (tieneRol(['DELEGADO'])): ?>
                        <li class="nav-item">
                            <a class="nav-link rivora-role-link <?= $navActivo('/rivora/views/delegado') ? 'active' : '' ?>"
                                href="/rivora/views/delegado/panel.php">Panel delegado</a>
                        </li>
                    <?php elseif (tieneRol(['ARBITRO'])): ?>
                        <li class="nav-item">
                            <a class="nav-link rivora-role-link <?= $navActivo('/rivora/views/partidos') ? 'active' : '' ?>"
                                href="/rivora/views/partidos/index.php">Zona árbitro</a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0 d-flex align-items-center gap-2">
                        <span class="navbar-text">Hola, <?= htmlspecialchars($_SESSION['user_nombre'] ?? 'Usuario'); ?></span>
                        <a class="btn btn-outline-light btn-sm" href="/rivora/logout.php">Cerrar sesión</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-rivora btn-sm" href="/rivora/views/auth/login.php">Iniciar sesión</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php
unset($rutaActual, $inicioActivo, $navActivo);
?>
