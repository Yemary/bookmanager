<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_admin();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

// Al confirmar (POST) se elimina
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_tienda'] ?? '';
    if ($tiendaModel->getById($id)) {
        $tiendaModel->delete($id);
        header('Location: index.php?msg=eliminada');
    } else {
        header('Location: index.php?msg=noexiste');
    }
    exit;
}

// Si entra por GET se muestra la confirmación
$id = $_GET['id'] ?? '';
$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    header('Location: index.php?msg=noexiste');
    exit;
}

$titulo_pagina = 'Eliminar tienda';
$menu_activo   = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card border-danger">
    <div class="card-body">
        <h5 class="text-danger">¿Seguro que quieres eliminar esta tienda?</h5>
        <p class="mb-1"><strong>Código:</strong> <?= htmlspecialchars($tienda['id_tienda']) ?></p>
        <p class="mb-1"><strong>Nombre:</strong> <?= htmlspecialchars($tienda['nombre_tienda']) ?></p>
        <p class="mb-3"><strong>Dirección:</strong>
            <?= htmlspecialchars($tienda['direcc_tienda']) ?>, <?= htmlspecialchars($tienda['ciudad']) ?>
        </p>

        <form method="POST">
            <input type="hidden" name="id_tienda" value="<?= htmlspecialchars($tienda['id_tienda']) ?>">
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash"></i> Sí, eliminar
            </button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>