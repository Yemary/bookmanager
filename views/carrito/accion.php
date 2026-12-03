<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_login();

if (es_admin() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/views/titulos/index.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Carrito.php';

if (!csrf_validar()) {
    header('Location: ' . BASE_URL . '/views/carrito/index.php?msg=expiro');
    exit;
}

$db = (new Database())->getConnection();
$carrito = new Carrito($db);

$accion = $_POST['accion'] ?? '';
$id     = trim($_POST['id'] ?? '');

switch ($accion) {
    case 'agregar':
        $cantidad = (int) ($_POST['cantidad'] ?? 1);
        if (!$carrito->agregar($id, $cantidad)) {
            // No está disponible: lo llevamos a la ficha de ese libro
            header('Location: ' . BASE_URL . '/views/titulos/ver.php?id=' . urlencode($id) . '&msg=nodisponible');
            exit;
        }
        if (!empty($_POST['ir_a_pagar'])) {
            header('Location: ' . BASE_URL . '/views/carrito/pagar.php');
        } else {
            header('Location: ' . BASE_URL . '/views/carrito/index.php?msg=agregado');
        }
        exit;

    case 'actualizar':
        if (!empty($_POST['quitar'])) {
            $carrito->quitar((string) $_POST['quitar']);
            header('Location: ' . BASE_URL . '/views/carrito/index.php?msg=quitado');
            exit;
        }
        foreach (($_POST['cantidades'] ?? []) as $idLibro => $cantidad) {
            $carrito->actualizar((string) $idLibro, (int) $cantidad);
        }
        header('Location: ' . BASE_URL . '/views/carrito/index.php?msg=actualizado');
        exit;

    case 'vaciar':
        $carrito->vaciar();
        header('Location: ' . BASE_URL . '/views/carrito/index.php?msg=vaciado');
        exit;
}

header('Location: ' . BASE_URL . '/views/carrito/index.php');
exit;