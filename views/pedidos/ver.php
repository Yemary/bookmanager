<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_login();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Pedido.php';

$db = (new Database())->getConnection();
$pedidoModel = new Pedido($db);

$id = (int) ($_GET['id'] ?? 0);
$pedido = $pedidoModel->getById($id);

// Un cliente solo puede ver sus propios pedidos
if (!$pedido || (!es_admin() && (int) $pedido['id_usuario'] !== usuario_actual()['id'])) {
    header('Location: index.php');
    exit;
}

// El administrador cambia el estado del pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && es_admin()) {
    if (csrf_validar()) {
        $nuevo = ($_POST['accion'] ?? '') === 'pagar' ? 'pagado' : (($_POST['accion'] ?? '') === 'cancelar' ? 'cancelado' : '');
        if ($nuevo !== '' && $pedidoModel->cambiarEstado($id, $nuevo)) {
            header('Location: ver.php?id=' . $id . '&msg=actualizado');
            exit;
        }
    }
    header('Location: ver.php?id=' . $id . '&msg=error');
    exit;
}

$items = $pedidoModel->getItems($id);
$msg   = $_GET['msg'] ?? '';

$titulo_pagina = 'Pedido ' . $pedido['referencia'];
$menu_activo   = 'pedidos';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if ($msg === 'creado'): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle"></i>
        <strong>¡Gracias por tu compra!</strong>
        <?php if ($pedido['metodo_pago'] === 'tarjeta'): ?>
            Tu pago fue aprobado (simulado).
        <?php else: ?>
            Tu pedido quedó <strong>pendiente de pago</strong>. Usa la referencia
            <strong><?= htmlspecialchars($pedido['referencia']) ?></strong> al pagar.
        <?php endif; ?>
    </div>
<?php elseif ($msg === 'actualizado'): ?>
    <div class="alert alert-success">Pedido actualizado.</div>
<?php elseif ($msg === 'error'): ?>
    <div class="alert alert-warning">No se pudo cambiar el estado del pedido.</div>
<?php endif; ?>

<a href="index.php" class="btn btn-secondary btn-sm mb-3">
    <i class="bi bi-arrow-left"></i> Volver a los pedidos
</a>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Libros del pedido</h5></div>
            <div class="card-body table-responsive p-0">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Libro</th>
                            <th class="text-end">Precio</th>
                            <th class="text-end">Cantidad</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $i): ?>
                            <tr>
                                <td><?= portada_libro($i['titulo'], '', 'sm', $i['id_titulo']) ?></td>
                                <td><?= htmlspecialchars($i['titulo']) ?></td>
                                <td class="text-end"><?= dinero((float) $i['precio']) ?></td>
                                <td class="text-end"><?= (int) $i['cantidad'] ?></td>
                                <td class="text-end"><?= dinero((float) $i['precio'] * (int) $i['cantidad']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Resumen</h5></div>
            <div class="card-body">
                <div class="summary-line"><span>Referencia</span><strong><?= htmlspecialchars($pedido['referencia']) ?></strong></div>
                <div class="summary-line"><span>Fecha</span><span><?= htmlspecialchars(substr($pedido['creado'], 0, 16)) ?></span></div>
                <div class="summary-line"><span>Estado</span><?= pill_pedido($pedido['estado']) ?></div>
                <div class="summary-line">
                    <span>Método</span>
                    <span><i class="bi <?= icono_metodo($pedido['metodo_pago']) ?>"></i> <?= htmlspecialchars(etiqueta_metodo($pedido['metodo_pago'])) ?></span>
                </div>
                <?php if ($pedido['metodo_pago'] === 'tarjeta' && $pedido['tarjeta_ultimos4']): ?>
                    <div class="summary-line">
                        <span>Tarjeta</span>
                        <span><?= htmlspecialchars($pedido['tarjeta_marca'] ?? 'Tarjeta') ?> •••• <?= htmlspecialchars($pedido['tarjeta_ultimos4']) ?></span>
                    </div>
                <?php endif; ?>
                <?php if (es_admin()): ?>
                    <div class="summary-line"><span>Cliente</span><span><?= htmlspecialchars($pedido['nombre']) ?></span></div>
                    <div class="summary-line"><span>Correo</span><span><?= htmlspecialchars($pedido['correo']) ?></span></div>
                <?php endif; ?>
                <div class="summary-line summary-total"><span>Total</span><span><?= dinero((float) $pedido['total']) ?></span></div>

                <?php if (es_admin() && $pedido['estado'] !== 'cancelado'): ?>
                    <form method="POST" class="mt-3 d-grid gap-2">
                        <?= csrf_campo() ?>
                        <?php if ($pedido['estado'] === 'pendiente'): ?>
                            <button type="submit" name="accion" value="pagar" class="btn btn-primary">
                                <i class="bi bi-check2-circle"></i> Marcar como pagado
                            </button>
                        <?php endif; ?>
                        <button type="submit" name="accion" value="cancelar" class="btn btn-danger"
                                onclick="return confirm('¿Cancelar este pedido?');">
                            <i class="bi bi-x-circle"></i> Cancelar pedido
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>