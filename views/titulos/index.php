<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_login();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();
$admin = es_admin();

$vista = ($_GET['vista'] ?? 'estanteria') === 'tabla' ? 'tabla' : 'estanteria';
$generoInicial = in_array($_GET['genero'] ?? '', Titulo::TIPOS, true) ? $_GET['genero'] : 'todos';

$mensajes = [
    'creado'      => 'Título creado correctamente.',
    'actualizado' => 'Título actualizado correctamente.',
    'eliminado'   => 'Título eliminado correctamente.',
    'noexiste'    => 'El título solicitado no existe.',
];
$msg = $_GET['msg'] ?? '';

$titulo_pagina = $admin ? 'Catálogo de libros' : 'Nuestro catálogo';
$menu_activo   = 'titulos';
require_once __DIR__ . '/../../includes/header.php';
?>

<?php if (isset($mensajes[$msg])): ?>
    <div class="alert alert-<?= $msg === 'noexiste' ? 'warning' : 'success' ?> alert-dismissible fade show">
        <?= $mensajes[$msg] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Barra de herramientas -->
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <div class="d-flex flex-wrap gap-2">
                <div class="input-group" style="max-width: 320px;">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" id="buscador" class="form-control" placeholder="Buscar por título, género o editorial...">
                </div>
                <select id="filtroEstado" class="form-select" style="max-width: 190px;">
                    <option value="todos">Todos los estados</option>
                    <?php foreach (Titulo::ESTADOS as $estado): ?>
                        <option value="<?= $estado ?>"><?= htmlspecialchars(etiqueta_estado($estado)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="d-flex gap-2">
                <div class="btn-group">
                    <a href="index.php?vista=estanteria"
                       class="btn btn-outline-secondary <?= $vista === 'estanteria' ? 'active' : '' ?>">
                        <i class="bi bi-bookshelf"></i> Estantería
                    </a>
                    <a href="index.php?vista=tabla"
                       class="btn btn-outline-secondary <?= $vista === 'tabla' ? 'active' : '' ?>">
                        <i class="bi bi-table"></i> Tabla
                    </a>
                </div>
                <?php if ($admin): ?>
                    <a href="crear.php" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Nuevo título
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Filtros por género -->
        <div class="d-flex flex-wrap gap-2" id="filtros">
            <button type="button" class="genre-chip" data-genero="todos">
                <i class="bi bi-collection"></i> Todos
            </button>
            <?php foreach (Titulo::TIPOS as $tipo): ?>
                <button type="button" class="genre-chip" data-genero="<?= $tipo ?>">
                    <i class="bi <?= icono_tipo($tipo) ?>"></i> <?= htmlspecialchars(etiqueta_tipo($tipo)) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php if (empty($titulos)): ?>
    <div class="alert alert-info">No hay títulos registrados.</div>
<?php elseif ($vista === 'estanteria'): ?>

    <!-- Vista estantería: 6 libros por estante -->
    <?php foreach (array_chunk($titulos, 6) as $estante): ?>
        <div class="shelf-wrap">
            <div class="shelf-row">
                <?php foreach ($estante as $t): ?>
                    <?php
                    $buscar  = mb_strtolower($t['titulo'] . ' ' . etiqueta_tipo($t['tipo']) . ' ' . ($t['nombre_pub'] ?? ''));
                    $apagado = $t['estado'] !== 'disponible';
                    $puedeComprar = !$apagado && $t['precio'] !== null;
                    $verUrl  = 'ver.php?id=' . urlencode($t['id_titulo']);
                    ?>
                    <div class="shelf-item"
                         data-buscar="<?= htmlspecialchars($buscar) ?>"
                         data-tipo="<?= htmlspecialchars($t['tipo']) ?>"
                         data-estado="<?= htmlspecialchars($t['estado']) ?>">

                        <a href="<?= $verUrl ?>" class="text-decoration-none text-reset d-block">
                            <div class="cover-wrap <?= $apagado ? 'is-off' : '' ?>">
                                <?= portada_libro($t['titulo'], $t['tipo'], '', $t['id_titulo']) ?>
                                <?= cinta_estado($t['estado']) ?>
                            </div>
                            <div class="shelf-title"><?= htmlspecialchars($t['titulo']) ?></div>
                        </a>
                        <div class="text-muted small"><?= htmlspecialchars($t['nombre_pub'] ?? 'Sin editorial') ?></div>
                        <span class="price-tag">
                            <?= $t['precio'] !== null ? '$' . number_format((float) $t['precio'], 2) : 'Sin precio' ?>
                        </span>

                        <div class="shelf-actions">
                            <?php if ($admin): ?>
                                <a href="<?= $verUrl ?>" class="btn btn-secondary btn-sm" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>"
                                   class="btn btn-warning btn-sm" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>"
                                   class="btn btn-danger btn-sm" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </a>
                            <?php elseif ($puedeComprar): ?>
                                <form method="POST" action="<?= BASE_URL ?>/views/carrito/accion.php">
                                    <?= csrf_campo() ?>
                                    <input type="hidden" name="accion" value="agregar">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($t['id_titulo']) ?>">
                                    <input type="hidden" name="cantidad" value="1">
                                    <button type="submit" class="btn btn-primary btn-sm w-100">
                                        <i class="bi bi-cart-plus"></i> Agregar
                                    </button>
                                </form>
                            <?php else: ?>
                                <a href="<?= $verUrl ?>" class="btn btn-secondary btn-sm w-100">
                                    <i class="bi bi-info-circle"></i>
                                    <?= $t['estado'] === 'disponible' ? 'Ver detalle' : htmlspecialchars(etiqueta_estado($t['estado'])) ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="shelf-board"></div>
        </div>
    <?php endforeach; ?>

<?php else: ?>

    <!-- Vista tabla -->
    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th></th>
                        <th>Código</th>
                        <th>Título</th>
                        <th>Género</th>
                        <th>Editorial</th>
                        <th class="text-end">Precio</th>
                        <th>Estado</th>
                        <?php if ($admin): ?>
                            <th class="text-end">Ventas</th>
                            <th>Publicación</th>
                            <th>Contrato</th>
                        <?php endif; ?>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($titulos as $t): ?>
                        <?php
                        $buscar = mb_strtolower($t['titulo'] . ' ' . etiqueta_tipo($t['tipo']) . ' ' . ($t['nombre_pub'] ?? ''));
                        ?>
                        <tr data-buscar="<?= htmlspecialchars($buscar) ?>"
                            data-tipo="<?= htmlspecialchars($t['tipo']) ?>"
                            data-estado="<?= htmlspecialchars($t['estado']) ?>">
                            <td><?= portada_libro($t['titulo'], $t['tipo'], 'sm', $t['id_titulo']) ?></td>
                            <td><?= htmlspecialchars($t['id_titulo']) ?></td>
                            <td>
                                <a href="ver.php?id=<?= urlencode($t['id_titulo']) ?>" class="text-decoration-none">
                                    <?= htmlspecialchars($t['titulo']) ?>
                                </a>
                            </td>
                            <td><span class="badge badge-tipo"><?= htmlspecialchars(etiqueta_tipo($t['tipo'])) ?></span></td>
                            <td><?= htmlspecialchars($t['nombre_pub'] ?? '—') ?></td>
                            <td class="text-end">
                                <?= $t['precio'] !== null ? '$' . number_format((float) $t['precio'], 2) : '—' ?>
                            </td>
                            <td><?= pill_estado($t['estado']) ?></td>
                            <?php if ($admin): ?>
                                <td class="text-end">
                                    <?= $t['total_ventas'] !== null ? number_format((int) $t['total_ventas']) : '—' ?>
                                </td>
                                <td><?= htmlspecialchars(substr($t['fecha_pub'], 0, 10)) ?></td>
                                <td>
                                    <?php if ($t['contrato'] === '1'): ?>
                                        <span class="badge text-bg-success">Sí</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">No</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                            <td class="text-end">
                                <a href="ver.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-secondary btn-sm" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if ($admin): ?>
                                    <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php endif; ?>

<script>
let generoActivo = <?= json_encode($generoInicial) ?>;

function filtrar() {
    const q = document.getElementById('buscador').value.toLowerCase();
    const estado = document.getElementById('filtroEstado').value;
    document.querySelectorAll('[data-buscar]').forEach(function (el) {
        const okTexto = el.dataset.buscar.includes(q);
        const okGenero = generoActivo === 'todos' || el.dataset.tipo === generoActivo;
        const okEstado = estado === 'todos' || el.dataset.estado === estado;
        el.style.display = (okTexto && okGenero && okEstado) ? '' : 'none';
    });
    document.querySelectorAll('.genre-chip').forEach(function (chip) {
        chip.classList.toggle('active', chip.dataset.genero === generoActivo);
    });
}

document.getElementById('buscador').addEventListener('input', filtrar);
document.getElementById('filtroEstado').addEventListener('change', filtrar);
document.querySelectorAll('.genre-chip').forEach(function (chip) {
    chip.addEventListener('click', function () {
        generoActivo = chip.dataset.genero;
        filtrar();
    });
});
filtrar();
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>