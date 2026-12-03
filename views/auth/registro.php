<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Usuario.php';

if (esta_logueado()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$db = (new Database())->getConnection();
$usuarioModel = new Usuario($db);

$errores = [];
$datos   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos   = $_POST;
    $errores = $usuarioModel->validarRegistro($datos);

    if (empty($errores)) {
        $usuario = $usuarioModel->registrar($datos);
        if ($usuario) {
            iniciar_sesion($usuario);
            header('Location: ' . BASE_URL . '/index.php?msg=bienvenida');
            exit;
        }
        $errores[] = 'No se pudo crear la cuenta. Intenta de nuevo.';
    }
}

$titulo_pagina = 'Crear cuenta';
require_once __DIR__ . '/../../includes/auth_header.php';
?>

<div class="auth-title">Crear cuenta</div>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger py-2">
        <ul class="mb-0 ps-3">
            <?php foreach ($errores as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" novalidate>
    <div class="auth-field">
        <span class="auth-field-icon"><i class="bi bi-person"></i></span>
        <input type="text" name="nombre" placeholder="Nombre" maxlength="60"
               value="<?= htmlspecialchars($datos['nombre'] ?? '') ?>" autofocus>
    </div>

    <div class="auth-field">
        <span class="auth-field-icon"><i class="bi bi-envelope"></i></span>
        <input type="email" name="correo" placeholder="Correo" maxlength="100"
               value="<?= htmlspecialchars($datos['correo'] ?? '') ?>">
    </div>

    <div class="auth-field">
        <span class="auth-field-icon"><i class="bi bi-lock"></i></span>
        <input type="password" name="clave" placeholder="Contraseña (mínimo 8 caracteres)">
        <button type="button" class="toggle-pass" title="Mostrar u ocultar"><i class="bi bi-eye"></i></button>
    </div>

    <div class="auth-field">
        <span class="auth-field-icon"><i class="bi bi-shield-lock"></i></span>
        <input type="password" name="confirmar" placeholder="Repetir contraseña">
        <button type="button" class="toggle-pass" title="Mostrar u ocultar"><i class="bi bi-eye"></i></button>
    </div>

    <button type="submit" class="btn-auth">Crear cuenta</button>
</form>

<div class="auth-bottom">
    ¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a>
</div>

<?php require_once __DIR__ . '/../../includes/auth_footer.php'; ?>