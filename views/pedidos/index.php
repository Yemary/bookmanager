<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_login();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Pedido.php';

$db = (new Database())->getConnection();
$pedidoModel = new Pedido($db);

$admin   = es_admin();
$pedidos = $admin ? $pedidoModel->getTodos() : $pedidoModel->getByUsuario(usuario_actual()['id']);

$titulo_pagina = $admin ? 'Pedidos de los clientes' : 'Mis pedidos';
$menu_activo   = 'pedidos';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if (empty($pedidos)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-bag" style="font-size: 3rem; color: var(--bm-lav);"></i>
            <h5 class="mt-2"><?= $admin ? 'Todavía no hay pedidos' : 'Aún no has hecho pedidos' ?></h5>
            <?php if (!$admin): ?>
                <a href="<?= BASE_URL ?>/views/titulos/index.php" class="btn btn-primary mt-2">
                    <i class="bi bi-book"></i> Ver el catálogo
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Referencia</th>
                        <th>Fecha</th>
                        <?php if ($admin): ?><th>Cliente</th><?php endif; ?>
                        <th>Método</th>
                        <th class="text-end">Total</th>
                        <th>Estado</th>
                        <th class="text-end">Detalle</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pedidos as $p): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($p['referencia']) ?></strong></td>
                            <td><?= htmlspecialchars(substr($p['creado'], 0, 16)) ?></td>
                            <?php if ($admin): ?>
                                <td>
                                    <?= htmlspecialchars($p['nombre']) ?><br>
                                    <small class="text-muted"><?= htmlspecialchars($p['correo']) ?></small>
                                </td>
                            <?php endif; ?>
                            <td><i class="bi <?= icono_metodo($p['metodo_pago']) ?>"></i> <?= htmlspecialchars(etiqueta_metodo($p['metodo_pago'])) ?></td>
                            <td class="text-end"><?= dinero((float) $p['total']) ?></td>
                            <td><?= pill_pedido($p['estado']) ?></td>
                            <td class="text-end">
                                <a href="ver.php?id=<?= (int) $p['id_pedido'] ?>" class="btn btn-secondary btn-sm">
                                    <i class="bi bi-eye"></i> Ver
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>