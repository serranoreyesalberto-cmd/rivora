<?php
require_once __DIR__ . '/../../config/auth.php';

$old = $_SESSION['contacto_old'] ?? [];
unset($_SESSION['contacto_old']);

$nombre = $old['nombre'] ?? '';
$email = $old['email'] ?? '';
$asunto = $old['asunto'] ?? '';
$mensaje = $old['mensaje'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - RIVORA</title>
    <?php require_once __DIR__ . '/../layouts/head_assets.php'; ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body class="bg-light">

<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Contacto</h1>
            <p class="text-muted mb-0">¿Tienes alguna duda? Estamos aquí para ayudarte.</p>
        </div>
    </div>

    <!-- Mensajes flash -->
    <?php if (isset($_SESSION['success_contacto'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['success_contacto']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success_contacto']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_contacto'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error_contacto']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error_contacto']); ?>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Información de contacto -->
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <h2 class="h5 mb-0">Información de contacto</h2>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Si tienes dudas sobre la liga, las inscripciones o los resultados, puedes contactar
                        con el equipo de RIVORA a través de cualquiera de estos medios.
                    </p>

                    <ul class="list-unstyled mb-0">
                        <li class="mb-3">
                            <div class="fw-semibold">Correo de soporte</div>
                            <a href="mailto:soporte@rivora.es">soporte@rivora.es</a>
                        </li>
                        <li class="mb-3">
                            <div class="fw-semibold">Teléfono / WhatsApp</div>
                            <a href="tel:+34600123456">+34 600 123 456</a>
                            <div class="text-muted small">Teléfono de ejemplo.</div>
                        </li>
                        <li class="mb-3">
                            <div class="fw-semibold">Horario de atención</div>
                            <span class="text-muted">Lunes a viernes, de 9:00 a 19:00</span>
                        </li>
                        <li>
                            <div class="fw-semibold">Ubicación</div>
                            <span class="text-muted">
                                Ciudad del Fútbol, Camino del Molino, s/n<br>
                                28500 Arganda del Rey (Madrid)
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Formulario de contacto -->
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h2 class="h5 mb-0">Envíanos un mensaje</h2>
                </div>
                <div class="card-body p-4">
                    <form id="formContacto" action="/rivora/controllers/ContactoController.php" method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre *</label>
                            <input type="text" class="form-control" id="nombre" name="nombre"
                                value="<?= htmlspecialchars($nombre); ?>"
                                minlength="2" maxlength="120" required>
                            <div class="invalid-feedback">Introduce tu nombre (mínimo 2 caracteres).</div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico *</label>
                            <input type="email" class="form-control" id="email" name="email"
                                value="<?= htmlspecialchars($email); ?>"
                                maxlength="150" required>
                            <div class="invalid-feedback">Introduce un correo electrónico válido.</div>
                        </div>

                        <div class="mb-3">
                            <label for="asunto" class="form-label">Asunto *</label>
                            <input type="text" class="form-control" id="asunto" name="asunto"
                                value="<?= htmlspecialchars($asunto); ?>"
                                minlength="3" maxlength="150" required>
                            <div class="invalid-feedback">Indica un asunto (mínimo 3 caracteres).</div>
                        </div>

                        <div class="mb-4">
                            <label for="mensaje" class="form-label">Mensaje *</label>
                            <textarea class="form-control" id="mensaje" name="mensaje" rows="5"
                                minlength="10" maxlength="2000" required><?= htmlspecialchars($mensaje); ?></textarea>
                            <div class="invalid-feedback">Escribe un mensaje de al menos 10 caracteres.</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Enviar mensaje</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Ubicacion de la sede con mapa pequeno -->
    <div class="row g-4 mt-4">
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <h2 class="h5 mb-0">Nuestra sede</h2>
                </div>
                <div class="card-body">
                    <div class="fw-semibold mb-1">Sede Principal RIVORA</div>
                    <p class="text-muted mb-2">
                        Ciudad del Fútbol, Camino del Molino, s/n<br>
                        28500 Arganda del Rey (Madrid)
                    </p>
                    <p class="small text-muted mb-0">
                        Instalaciones donde se disputan los partidos de la liga.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <h2 class="h5 mb-0">Ubicación</h2>
                </div>
                <div class="card-body p-2">
                    <div id="mapa-sedes" class="rivora-map-small"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const formContacto = document.getElementById('formContacto');

    formContacto.addEventListener('submit', function (event) {
        if (!formContacto.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        formContacto.classList.add('was-validated');
    });

    const contenedorMapa = document.getElementById('mapa-sedes');
    if (contenedorMapa) {
        const mapa = L.map('mapa-sedes').setView([40.29171732688337, -3.4272317276073543], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(mapa);

        L.marker([40.29171732688337, -3.4272317276073543])
            .addTo(mapa)
            .bindPopup('<b>Sede Principal RIVORA</b><br>Ciudad del Fútbol, Arganda del Rey.')
            .openPopup();
    }
</script>
</body>
</html>
