<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_login();

if (es_admin()) {
    header('Location: ' . BASE_URL . '/views/titulos/index.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Carrito.php';

$db = (new Database())->getConnection();
$carrito = new Carrito($db);
$items = $carrito->detalle();
$total = $carrito->total($items);
$hayComprables = !empty(array_filter($items, fn($i) => $i['comprable']));

$mensajes = [
    'agregado'    => 'Libro agregado al carrito.',
    'quitado'     => 'Libro quitado del carrito.',
    'actualizado' => 'Carrito actualizado.',
    'vaciado'     => 'El carrito quedó vacío.',
    'expiro'      => 'La sesión del formulario expiró. Intenta de nuevo.',
];
$msg = $_GET['msg'] ?? '';

$titulo_pagina = 'Mi carrito';
$menu_activo   = 'carrito';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if (isset($mensajes[$msg])): ?>
    <div class="alert alert-<?= $msg === 'expiro' ? 'warning' : 'success' ?> alert-dismissible fade show">
        <?= $mensajes[$msg] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (empty($items)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-cart3" style="font-size: 3rem; color: var(--bm-lav);"></i>
            <h5 class="mt-2">Tu carrito está vacío</h5>
            <p class="text-muted">Busca un libro en el catálogo y agrégalo.</p>
            <a href="<?= BASE_URL ?>/views/titulos/index.php" class="btn btn-primary">
                <i class="bi bi-book"></i> Ver el catálogo
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <form method="POST" action="accion.php">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="accion" value="actualizar">
                    <div class="card-body table-responsive p-0">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Libro</th>
                                    <th class="text-end">Precio</th>
                                    <th style="width: 110px;">Cantidad</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $i): ?>
                                    <tr>
                                        <td><?= portada_libro($i['titulo'], $i['tipo'], 'sm', $i['id_titulo']) ?></td>
                                        <td>
                                            <a href="<?= BASE_URL ?>/views/titulos/ver.php?id=<?= urlencode($i['id_titulo']) ?>"
                                               class="text-decoration-none"><?= htmlspecialchars($i['titulo']) ?></a>
                                            <?php if (!$i['comprable']): ?>
                                                <div class="small text-danger">
                                                    Ya no está disponible: no se incluirá en el pedido.
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end"><?= dinero($i['precio']) ?></td>
                                        <td>
                                            <input type="number" min="0" max="10" class="form-control form-control-sm"
                                                   name="cantidades[<?= htmlspecialchars($i['id_titulo']) ?>]"
                                                   value="<?= $i['cantidad'] ?>">
                                        </td>
                                        <td class="text-end"><?= $i['comprable'] ? dinero($i['subtotal']) : '—' ?></td>
                                        <td class="text-end">
                                            <button type="submit" name="quitar" value="<?= htmlspecialchars($i['id_titulo']) ?>"
                                                    class="btn btn-danger btn-sm" title="Quitar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-transparent d-flex flex-wrap gap-2 justify-content-between">
                        <a href="<?= BASE_URL ?>/views/titulos/index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Seguir comprando
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-arrow-repeat"></i> Actualizar cantidades
                        </button>
                    </div>
                </form>
            </div>

            <form method="POST" action="accion.php" class="mt-2">
                <?= csrf_campo() ?>
                <input type="hidden" name="accion" value="vaciar">
                <button type="submit" class="btn btn-link text-danger p-0">
                    <i class="bi bi-x-circle"></i> Vaciar carrito
                </button>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h5 class="card-title mb-0">Resumen</h5></div>
                <div class="card-body">
                    <div class="summary-line"><span>Libros</span>
                        <span><?= array_sum(array_map(fn($i) => $i['comprable'] ? $i['cantidad'] : 0, $items)) ?></span>
                    </div>
                    <div class="summary-line summary-total"><span>Total</span><span><?= dinero($total) ?></span></div>

                    <?php if ($hayComprables): ?>
                        <a href="pagar.php" class="btn btn-primary w-100 mt-3">
                            <i class="bi bi-credit-card"></i> Ir a pagar
                        </a>
                    <?php else: ?>
                        <button class="btn btn-secondary w-100 mt-3" disabled>No hay libros para comprar</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>