<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_admin();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header('Location: index.php?msg=noexiste');
    exit;
}

$errores = [];
$datos   = $tienda;
$esNuevo = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    $datos['id_tienda'] = $id;
    $errores = $tiendaModel->validar($datos, false);

    if (empty($errores)) {
        $tiendaModel->update($id, $datos);
        header('Location: index.php?msg=actualizada');
        exit;
    }
}

$titulo_pagina = 'Editar tienda';
$menu_activo   = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';