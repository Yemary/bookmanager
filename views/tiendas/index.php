<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_admin();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$mensajes = [
    'creada'      => 'Tienda creada correctamente.',
    'actualizada' => 'Tienda actualizada correctamente.',
    'eliminada'   => 'Tienda eliminada correctamente.',
    'noexiste'    => 'La tienda solicitada no existe.',
];
$msg = $_GET['msg'] ?? '';

$titulo_pagina = 'Nuestras tiendas';
$menu_activo   = 'tiendas';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if (isset($mensajes[$msg])): ?>
    <div class="alert alert-<?= $msg === 'noexiste' ? 'warning' : 'success' ?> alert-dismissible fade show">
        <?= $mensajes[$msg] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Banner -->
<div class="bm-hero mb-4 d-flex flex-wrap gap-3 justify-content-between align-items-center" style="padding: 1.25rem 1.75rem;">
    <div class="d-flex align-items-center gap-3">
        <div class="bm-stat-icon" style="background:#fff; font-size:1.8rem;"><i class="bi bi-shop"></i></div>
        <div>
            <h4 class="mb-0" style="font-family: Georgia, serif;">Red de tiendas</h4>
            <div class="text-muted"><?= count($tiendas) ?> tiendas donde se venden tus libros</div>
        </div>
    </div>
    <a href="crear.php" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Nueva tienda
    </a>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <h5 class="card-title mb-0"><i class="bi bi-geo-alt"></i> Listado de tiendas</h5>
        <div class="input-group" style="max-width: 300px;">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" id="buscador" class="form-control" placeholder="Buscar tienda o ciudad...">
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Tienda</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>País</th>
                    <th>C. Postal</th>
                    <th>Términos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tiendas)): ?>
                    <tr><td colspan="9" class="text-center text-muted">No hay tiendas registradas.</td></tr>
                <?php endif; ?>
                <?php foreach ($tiendas as $t): ?>
                    <?php $buscar = mb_strtolower($t['nombre_tienda'] . ' ' . $t['ciudad'] . ' ' . $t['direcc_tienda']); ?>
                    <tr data-buscar="<?= htmlspecialchars($buscar) ?>">
                        <td><span class="badge badge-tipo"><?= htmlspecialchars($t['id_tienda']) ?></span></td>
                        <td><i class="bi bi-shop text-muted"></i> <strong><?= htmlspecialchars($t['nombre_tienda']) ?></strong></td>
                        <td><?= htmlspecialchars($t['direcc_tienda']) ?></td>
                        <td><?= htmlspecialchars($t['ciudad']) ?></td>
                        <td><?= htmlspecialchars($t['estado']) ?></td>
                        <td><?= htmlspecialchars($t['pais']) ?></td>
                        <td><?= htmlspecialchars($t['cod_postal']) ?></td>
                        <td><?= htmlspecialchars($t['terminos']) ?></td>
                        <td class="text-end">
                            <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('buscador').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('[data-buscar]').forEach(function (fila) {
        fila.style.display = fila.dataset.buscar.includes(q) ? '' : 'none';
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>