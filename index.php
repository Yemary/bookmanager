<?php
require_once __DIR__ . '/includes/auth.php';
requerir_login();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Titulo.php';

$db = (new Database())->getConnection();

$consultas = [
    'tiendas'      => 'SELECT COUNT(*) FROM tiendas',
    'titulos'      => 'SELECT COUNT(*) FROM titulos',
    'publicadores' => 'SELECT COUNT(*) FROM publicadores',
];
$conteos = [];
foreach ($consultas as $clave => $sql) {
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $conteos[$clave] = $stmt->fetchColumn();
}

// Cantidad de libros por género
$stmt = $db->prepare('SELECT tipo, COUNT(*) AS total FROM titulos GROUP BY tipo');
$stmt->execute();
$porTipo = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Cantidad de libros por estado
$stmt = $db->prepare('SELECT estado, COUNT(*) AS total FROM titulos GROUP BY estado');
$stmt->execute();
$porEstado = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$tituloModel = new Titulo($db);
$masVendidos = $tituloModel->getMasVendidos(6);

// Lomos de libros para el banner: [alto en px, color]
$lomos = [
    [120, '#f7d6e0'], [165, '#d8eaf8'], [140, '#fcf1c8'], [178, '#d5f0e2'],
    [130, '#e3dbf7'], [160, '#fde4d0'], [112, '#cfe3f5'], [150, '#f3c9d6'],
];

$msg = $_GET['msg'] ?? '';

$titulo_pagina = 'Inicio';
$menu_activo   = 'inicio';
require_once __DIR__ . '/includes/header.php';
?>

<?php if ($msg === 'sinpermiso'): ?>
    <div class="alert alert-warning alert-dismissible fade show">
        No tienes permiso para entrar a esa sección.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif ($msg === 'bienvenida'): ?>
    <div class="alert alert-success alert-dismissible fade show">
        ¡Cuenta creada! Bienvenido/a a BookManager<?= es_admin() ? ': eres el administrador del sistema.' : '.' ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Banner de bienvenida -->
<div class="bm-hero mb-4 d-flex flex-wrap gap-4 justify-content-between align-items-center">
    <div>
        <h2 class="mb-2">Hola, <?= htmlspecialchars(explode(' ', usuario_actual()['nombre'])[0]) ?></h2>
        <p class="mb-3">Libros, editoriales y tiendas en un solo lugar. Revisa el catálogo y mantén el inventario al día.</p>
        <a href="<?= BASE_URL ?>/views/titulos/index.php" class="btn btn-primary me-2">
            <i class="bi bi-book"></i> Ver el catálogo
        </a>
        <?php if (es_admin()): ?>
            <a href="<?= BASE_URL ?>/views/tiendas/index.php" class="btn btn-light">
                <i class="bi bi-shop"></i> Ver tiendas
            </a>
        <?php endif; ?>
    </div>
    <div class="hero-shelf d-none d-md-flex">
        <?php foreach ($lomos as $i => [$alto, $color]): ?>
            <div class="spine <?= $i === count($lomos) - 1 ? 'tilt' : '' ?>"
                 style="height: <?= $alto ?>px; background: <?= $color ?>;"></div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Estadísticas -->
<div class="row mb-3">
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="card h-100">
            <div class="bm-stat">
                <div class="bm-stat-icon" style="background:#d8eaf8"><i class="bi bi-book"></i></div>
                <div>
                    <div class="bm-stat-number"><?= $conteos['titulos'] ?></div>
                    <div class="text-muted">Libros en catálogo</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="card h-100">
            <div class="bm-stat">
                <div class="bm-stat-icon" style="background:#fde4d0"><i class="bi bi-shop"></i></div>
                <div>
                    <div class="bm-stat-number"><?= $conteos['tiendas'] ?></div>
                    <div class="text-muted">Tiendas</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="bm-stat">
                <div class="bm-stat-icon" style="background:#d5f0e2"><i class="bi bi-building"></i></div>
                <div>
                    <div class="bm-stat-number"><?= $conteos['publicadores'] ?></div>
                    <div class="text-muted">Editoriales</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estado del inventario -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <?php foreach (Titulo::ESTADOS as $estado): ?>
        <a href="<?= BASE_URL ?>/views/titulos/index.php" class="estado-pill estado-<?= $estado ?>" style="text-decoration:none;">
            <?= htmlspecialchars(etiqueta_estado($estado)) ?>: <?= (int) ($porEstado[$estado] ?? 0) ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Explora por género -->
<h4 class="section-title mb-3"><i class="bi bi-bookmarks"></i> Explora por género</h4>
<div class="row g-3 mb-4">
    <?php foreach (Titulo::TIPOS as $tipo): ?>
        <?php $total = (int) ($porTipo[$tipo] ?? 0); ?>
        <div class="col-6 col-md-4 col-xl-2">
            <a class="genre-tile tipo-<?= strtolower($tipo) ?>"
               href="<?= BASE_URL ?>/views/titulos/index.php?genero=<?= urlencode($tipo) ?>">
                <i class="bi <?= icono_tipo($tipo) ?>"></i>
                <div>
                    <div class="genre-name"><?= htmlspecialchars(etiqueta_tipo($tipo)) ?></div>
                    <div class="genre-count"><?= $total ?> <?= $total === 1 ? 'libro' : 'libros' ?></div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<!-- Los más vendidos en el estante -->
<h4 class="section-title mb-3"><i class="bi bi-star"></i> Los más vendidos</h4>
<div class="shelf-wrap">
    <div class="shelf-row">
        <?php foreach ($masVendidos as $libro): ?>
            <div class="shelf-item">
                <div class="cover-wrap <?= $libro['estado'] !== 'disponible' ? 'is-off' : '' ?>">
                    <?= portada_libro($libro['titulo'], $libro['tipo'], '', $libro['id_titulo']) ?>
                    <?= cinta_estado($libro['estado']) ?>
                </div>
                <div class="shelf-title"><?= htmlspecialchars($libro['titulo']) ?></div>
                <span class="price-tag"><?= number_format((int) $libro['total_ventas']) ?> ventas</span>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="shelf-board"></div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>