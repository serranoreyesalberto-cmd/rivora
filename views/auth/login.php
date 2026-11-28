<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../layouts/header.php';
?>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm p-4 mt-4">
            <h2 class="text-center mb-4">Iniciar Sesión</h2>

            <!-- Mostrar mensaje de error si existe -->
            <?php if (isset($_SESSION['error_login'])): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($_SESSION['error_login']); ?>
                </div>
                <?php unset($_SESSION['error_login']); ?>
            <?php endif; ?>
            
            <form action="/rivora/controllers/AuthController.php" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
            </form>

            </div>
        </div>
    </div>

<?php
    require_once __DIR__ .'/../layouts/footer.php';
?>