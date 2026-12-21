<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../layouts/header.php';
?>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm p-4 mt-4">
            <h2 class="text-center mb-4">Registrar Usuario</h2>

            <!-- Mostrar mensaje de error si existe -->
            <?php if (isset($_SESSION['error_register'])): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($_SESSION['error_register']); ?>
                </div>
                <?php unset($_SESSION['error_register']); ?>
            <?php endif; ?>
            
            <!-- Formulario de registro -->
            <form action="/rivora/controllers/AuthController.php" method="POST">
                <input type="hidden" name="action" value="register">

                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" name="email" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" minlength="6" class="form-control" id="password" name="password" required>
                </div>

                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirmar Contraseña</label>
                    <input type="password" minlength="6" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>

                <div class="mb-3">
                    <label for="apellidos" class="form-label">Apellidos</label>
                    <input type="text" class="form-control" id="apellidos" name="apellidos" required>
                </div>

                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Registrarme</button>

                <a href="login.php" class="btn btn-link w-100">¿Ya tienes una cuenta? Inicia sesión</a>

            </form>

            </div>
        </div>
    </div>

    <!-- Agregar validación de contraseña en el lado del cliente -->
<?php
    require_once __DIR__ .'/../layouts/footer.php';
?>