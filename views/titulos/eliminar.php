<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_admin();

require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

// Al confirmar (POST) se elimina
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_titulo'] ?? '';
    if ($tituloModel->getById($id)) {
        $tituloModel->delete($id);
        borrar_portada($id);
        header('Location: index.php?msg=eliminado');
    } else {
        header('Location: index.php?msg=noexiste');
    }
    exit;
}

// Si entra por GET se muestra la confirmación
$id = $_GET['id'] ?? '';
$titulo = $tituloModel->getById($id);

if (!$titulo) {
    header('Location: index.php?msg=noexiste');
    exit;
}

$titulo_pagina = 'Eliminar título';
$menu_activo   = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="card border-danger">
    <div class="card-body d-flex flex-wrap gap-4">
        <div style="width: 110px;">
            <?= portada_libro($titulo['titulo'], $titulo['tipo'], '', $titulo['id_titulo']) ?>
        </div>
        <div>
            <h5 class="text-danger">¿Seguro que quieres eliminar este título?</h5>
            <p class="mb-1"><strong>Código:</strong> <?= htmlspecialchars($titulo['id_titulo']) ?></p>
            <p class="mb-3"><strong>Título:</strong> <?= htmlspecialchars($titulo['titulo']) ?></p>

            <form method="POST">
                <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($titulo['id_titulo']) ?>">
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Sí, eliminar
                </button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>