<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/helpers_tienda.php';
require_once __DIR__ . '/../models/Carrito.php';

requerir_login();

$usuario       = usuario_actual();
$enCarrito     = Carrito::cantidad();
$titulo_pagina = $titulo_pagina ?? 'BookManager';
$menu_activo   = $menu_activo ?? 'inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo_pagina) ?> | BookManager</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/adminlte.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bookmanager.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/tienda.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    <!-- Barra superior -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-md-block">
                    <span class="nav-link text-muted">
                        <i class="bi bi-journal-bookmark"></i> Sistema de Gestión de Librería
                    </span>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center">
                <?php if (!es_admin()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/views/carrito/index.php" title="Mi carrito">
                            <i class="bi bi-cart3"></i>
                            <?php if ($enCarrito > 0): ?>
                                <span class="badge text-bg-warning"><?= $enCarrito ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item d-none d-md-block">
                    <span class="nav-link">
                        <i class="bi bi-person-circle"></i>
                        <?= htmlspecialchars($usuario['nombre']) ?>
                        <span class="badge badge-tipo"><?= es_admin() ? 'Administrador' : 'Cliente' ?></span>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/views/auth/logout.php" title="Cerrar sesión">
                        <i class="bi bi-box-arrow-right"></i>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Menú lateral -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= BASE_URL ?>/index.php" class="brand-link d-flex align-items-center">
                <span class="brand-logo"><i class="bi bi-book-half"></i></span>
                <span class="ms-2 d-flex flex-column">
                    <span class="brand-text">BookManager</span>
                    <span class="brand-sub">Librería</span>
                </span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" role="menu">
                    <li class="nav-header">PRINCIPAL</li>
                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/index.php"
                           class="nav-link <?= $menu_activo === 'inicio' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-house-heart"></i>
                            <p>Inicio</p>
                        </a>
                    </li>
                    <li class="nav-header">LIBRERÍA</li>
                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/views/titulos/index.php"
                           class="nav-link <?= $menu_activo === 'titulos' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-book"></i>
                            <p><?= es_admin() ? 'Títulos' : 'Catálogo' ?></p>
                        </a>
                    </li>
                    <?php if (es_admin()): ?>
                        <li class="nav-item">
                            <a href="<?= BASE_URL ?>/views/tiendas/index.php"
                               class="nav-link <?= $menu_activo === 'tiendas' ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-shop"></i>
                                <p>Tiendas</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_URL ?>/views/pedidos/index.php"
                               class="nav-link <?= $menu_activo === 'pedidos' ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-receipt"></i>
                                <p>Pedidos</p>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="<?= BASE_URL ?>/views/carrito/index.php"
                               class="nav-link <?= $menu_activo === 'carrito' ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-cart3"></i>
                                <p>
                                    Mi carrito
                                    <?php if ($enCarrito > 0): ?>
                                        <span class="badge text-bg-warning ms-1"><?= $enCarrito ?></span>
                                    <?php endif; ?>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_URL ?>/views/pedidos/index.php"
                               class="nav-link <?= $menu_activo === 'pedidos' ? 'active' : '' ?>">
                                <i class="nav-icon bi bi-bag-check"></i>
                                <p>Mis pedidos</p>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Contenido principal -->
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0"><?= htmlspecialchars($titulo_pagina) ?></h3>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">