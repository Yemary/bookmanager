<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_admin();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? '';
$titulo = $tituloModel->getById($id);

if (!$titulo) {
    header('Location: index.php?msg=noexiste');
    exit;
}

$publicadores = $tituloModel->getPublicadores();
$errores = [];
$datos   = $titulo;
$esNuevo = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    $datos['id_titulo'] = $id;
    $errores = $tituloModel->validar($datos, false);

    if (empty($errores)) {
        $tituloModel->update($id, $datos);
        header('Location: index.php?msg=actualizado');
        exit;
    }
}

$titulo_pagina = 'Editar título';
$menu_activo   = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';