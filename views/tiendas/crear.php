<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_admin();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$errores = [];
$datos   = [];
$esNuevo = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos   = $_POST;
    $errores = $tiendaModel->validar($datos, true);

    if (empty($errores)) {
        $tiendaModel->create($datos);
        header('Location: index.php?msg=creada');
        exit;
    }
}

$titulo_pagina = 'Nueva tienda';
$menu_activo   = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';