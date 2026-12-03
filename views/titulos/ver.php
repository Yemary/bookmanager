<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_login();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? '';
$libro = $tituloModel->getById($id);

if (!$libro) {
    header('Location: index.php?msg=noexiste');
    exit;
}

$editorial = 'Sin editorial';
foreach ($tituloModel->getPublicadores() as $p) {
    if ($p['id_pub'] === $libro['id_pub']) {
        $editorial = $p['nombre_pub'];
        break;
    }
}

$relacionados = $tituloModel->getRelacionados($libro['tipo'], $id, 6);
$disponible   = $libro['estado'] === 'disponible';
$conPrecio    = $libro['precio'] !== null;
$msg          = $_GET['msg'] ?? '';

$titulo_pagina = $libro['titulo'];
$menu_activo   = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if ($msg === 'nodisponible'): ?>
    <div class="alert alert-warning alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i>
        No pudimos agregar este libro al carrito porque no está disponible.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<a href="index.php" class="btn btn-secondary btn-sm mb-3">
    <i class="bi bi-arrow-left"></i> Volver al catálogo
</a>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="detail-cover">
                    <div class="cover-wrap <?= $disponible ? '' : 'is-off' ?>">
                        <?= portada_libro($libro['titulo'], $libro['tipo'], '', $libro['id_titulo']) ?>
                        <?= cinta_estado($libro['estado']) ?>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <h2 class="detail-title mb-2"><?= htmlspecialchars($libro['titulo']) ?></h2>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge badge-tipo">
                        <i class="bi <?= icono_tipo($libro['tipo']) ?>"></i>
                        <?= htmlspecialchars(etiqueta_tipo($libro['tipo'])) ?>
                    </span>
                    <?= pill_estado($libro['estado']) ?>
                </div>

                <div class="detail-price mb-3">
                    <?= $conPrecio ? dinero((float) $libro['precio']) : 'Sin precio' ?>
                </div>

                <ul class="list-unstyled mb-3">
                    <li><i class="bi bi-building text-muted"></i> <strong>Editorial:</strong> <?= htmlspecialchars($editorial) ?></li>
                    <li><i class="bi bi-calendar3 text-muted"></i> <strong>Publicado:</strong> <?= htmlspecialchars(substr($libro['fecha_pub'], 0, 10)) ?></li>
                    <li><i class="bi bi-upc text-muted"></i> <strong>Código:</strong> <?= htmlspecialchars($libro['id_titulo']) ?></li>
                    <?php if (es_admin()): ?>
                        <li><i class="bi bi-graph-up text-muted"></i> <strong>Ventas:</strong> <?= number_format((int) $libro['total_ventas']) ?></li>
                        <li><i class="bi bi-file-earmark-text text-muted"></i> <strong>Contrato:</strong> <?= $libro['contrato'] === '1' ? 'Sí' : 'No' ?></li>
                    <?php endif; ?>
                </ul>

                <?php if (trim((string) $libro['notas']) !== ''): ?>
                    <p class="text-muted"><?= nl2br(htmlspecialchars($libro['notas'])) ?></p>
                <?php endif; ?>

                <hr>

                <?php if (es_admin()): ?>
                    <a href="editar.php?id=<?= urlencode($libro['id_titulo']) ?>" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <a href="eliminar.php?id=<?= urlencode($libro['id_titulo']) ?>" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Eliminar
                    </a>

                <?php elseif ($disponible && $conPrecio): ?>
                    <form method="POST" action="<?= BASE_URL ?>/views/carrito/accion.php"
                          class="d-flex flex-wrap gap-2 align-items-center">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="accion" value="agregar">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($libro['id_titulo']) ?>">
                        <select name="cantidad" class="form-select qty-input">
                            <?php for ($n = 1; $n <= 10; $n++): ?>
                                <option value="<?= $n ?>"><?= $n ?></option>
                            <?php endfor; ?>
                        </select>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-cart-plus"></i> Agregar al carrito
                        </button>
                        <button type="submit" name="ir_a_pagar" value="1" class="btn btn-success">
                            <i class="bi bi-lightning-charge"></i> Comprar ahora
                        </button>
                    </form>

                <?php elseif ($libro['estado'] === 'caducado'): ?>
                    <div class="alert alert-danger mb-2">
                        <i class="bi bi-x-octagon"></i>
                        <strong>Este libro está caducado</strong> y ya no se vende.
                    </div>
                    <button class="btn btn-secondary" disabled>No se puede comprar</button>

                <?php elseif (!$disponible): ?>
                    <div class="alert alert-warning mb-2">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Este libro no está disponible por ahora.</strong> Vuelve a revisar más adelante.
                    </div>
                    <button class="btn btn-secondary" disabled>No disponible</button>

                <?php else: ?>
                    <div class="alert alert-info mb-2">Este libro todavía no tiene precio asignado.</div>
                    <button class="btn btn-secondary" disabled>No disponible para compra</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($relacionados)): ?>
    <h4 class="section-title mb-3"><i class="bi bi-bookmarks"></i> Más de <?= htmlspecialchars(etiqueta_tipo($libro['tipo'])) ?></h4>
    <div class="shelf-wrap">
        <div class="shelf-row">
            <?php foreach ($relacionados as $r): ?>
                <a href="ver.php?id=<?= urlencode($r['id_titulo']) ?>" class="shelf-item text-decoration-none text-reset">
                    <div class="cover-wrap <?= $r['estado'] === 'disponible' ? '' : 'is-off' ?>">
                        <?= portada_libro($r['titulo'], $r['tipo'], '', $r['id_titulo']) ?>
                        <?= cinta_estado($r['estado']) ?>
                    </div>
                    <div class="shelf-title"><?= htmlspecialchars($r['titulo']) ?></div>
                    <span class="price-tag"><?= $r['precio'] !== null ? dinero((float) $r['precio']) : 'Sin precio' ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="shelf-board"></div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>