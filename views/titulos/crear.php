<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_admin();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$publicadores = $tituloModel->getPublicadores();
$errores = [];
$datos   = ['estado' => 'disponible', 'contrato' => '1'];
$esNuevo = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos   = $_POST;
    $errores = $tituloModel->validar($datos, true);

    if (empty($errores)) {
        $tituloModel->create($datos);
        header('Location: index.php?msg=creado');
        exit;
    }
}

$titulo_pagina = 'Nuevo título';
$menu_activo   = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';