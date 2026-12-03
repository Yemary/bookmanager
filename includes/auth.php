<?php
require_once __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function usuario_actual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function esta_logueado(): bool
{
    return usuario_actual() !== null;
}

function es_admin(): bool
{
    return (usuario_actual()['rol'] ?? '') === 'admin';
}

function iniciar_sesion(array $usuario): void
{
    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id'     => (int) $usuario['id_usuario'],
        'nombre' => $usuario['nombre'],
        'correo' => $usuario['correo'],
        'rol'    => $usuario['rol'],
    ];
}

function cerrar_sesion(): void
{
    $_SESSION = [];
    session_destroy();
}

// Si no ha iniciado sesión, lo manda al login
function requerir_login(): void
{
    if (!esta_logueado()) {
        header('Location: ' . BASE_URL . '/views/auth/login.php');
        exit;
    }
}

// Solo para administradores
function requerir_admin(): void
{
    requerir_login();
    if (!es_admin()) {
        header('Location: ' . BASE_URL . '/index.php?msg=sinpermiso');
        exit;
    }
}


// ---------- Protección de formularios (token CSRF) ----------

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars(csrf_token()) . '">';
}

function csrf_validar(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}