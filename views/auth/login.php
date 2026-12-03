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

$error  = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo  = trim($_POST['correo'] ?? '');
    $usuario = $usuarioModel->verificar($correo, (string) ($_POST['clave'] ?? ''));

    if ($usuario) {
        iniciar_sesion($usuario);
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
    $error = 'Correo o contraseña incorrectos.';
}

$titulo_pagina = 'Iniciar sesión';
require_once __DIR__ . '/../../includes/auth_header.php';
?>

<div class="auth-title">Iniciar sesión</div>

<?php if (($_GET['msg'] ?? '') === 'salio'): ?>
    <div class="alert alert-success py-2">Cerraste sesión correctamente.</div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" novalidate>
    <div class="auth-field">
        <span class="auth-field-icon"><i class="bi bi-envelope"></i></span>
        <input type="email" name="correo" placeholder="Correo" value="<?= htmlspecialchars($correo) ?>" autofocus>
    </div>

    <div class="auth-field">
        <span class="auth-field-icon"><i class="bi bi-lock"></i></span>
        <input type="password" name="clave" placeholder="Contraseña">
        <button type="button" class="toggle-pass" title="Mostrar u ocultar"><i class="bi bi-eye"></i></button>
    </div>

    <button type="submit" class="btn-auth">Entrar</button>
</form>

<div class="auth-bottom">
    ¿No tienes cuenta? <a href="registro.php">Crear cuenta</a>
</div>

<?php require_once __DIR__ . '/../../includes/auth_footer.php'; ?>