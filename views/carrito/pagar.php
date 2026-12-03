<?php
require_once __DIR__ . '/../../includes/auth.php';
requerir_login();

if (es_admin()) {
    header('Location: ' . BASE_URL . '/views/titulos/index.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Carrito.php';
require_once __DIR__ . '/../../models/Pago.php';
require_once __DIR__ . '/../../models/Pedido.php';

$db = (new Database())->getConnection();
$carrito = new Carrito($db);
$pagoModel = new Pago();
$pedidoModel = new Pedido($db);

$items = $carrito->detalle();
$comprables = array_values(array_filter($items, fn($i) => $i['comprable']));

if (empty($comprables)) {
    header('Location: ' . BASE_URL . '/views/carrito/index.php');
    exit;
}

$total   = $carrito->total($items);
$errores = [];
$metodo  = 'tarjeta';
$nombreTarjeta = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validar()) {
        $errores[] = 'La sesión del formulario expiró. Intenta de nuevo.';
    } else {
        $metodo = $_POST['metodo'] ?? '';
        $nombreTarjeta = trim($_POST['tarjeta_nombre'] ?? '');

        if (!array_key_exists($metodo, Pago::METODOS)) {
            $errores[] = 'Elige un método de pago.';
            $metodo = 'tarjeta';
        } elseif ($metodo === 'tarjeta') {
            $errores = $pagoModel->validarTarjeta($_POST);
        }

        if (empty($errores)) {
            $marca = null;
            $ultimos4 = null;
            if ($metodo === 'tarjeta') {
                // Solo se conserva la marca y los últimos 4 dígitos. Nada más se guarda.
                $numero   = $pagoModel->limpiarNumero((string) $_POST['tarjeta_numero']);
                $marca    = $pagoModel->marca($numero);
                $ultimos4 = $pagoModel->ultimos4($numero);
            }

            $idPedido = $pedidoModel->crear(usuario_actual()['id'], $items, $metodo, $marca, $ultimos4);
            if ($idPedido) {
                $carrito->vaciar();
                header('Location: ' . BASE_URL . '/views/pedidos/ver.php?id=' . $idPedido . '&msg=creado');
                exit;
            }
            $errores[] = 'No se pudo crear el pedido. Intenta de nuevo.';
        }
    }
}

$descripciones = [
    'tarjeta'       => 'Visa, Mastercard o American Express',
    'transferencia' => 'Pagas desde tu banco y el pedido queda pendiente hasta confirmarlo',
    'efectivo'      => 'Pagas cuando recibes o retiras tu pedido',
];

$titulo_pagina = 'Finalizar compra';
$menu_activo   = 'carrito';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="alert alert-info">
    <i class="bi bi-info-circle"></i>
    <strong>Pago de demostración.</strong> No se cobra nada. Usa una tarjeta de prueba
    (por ejemplo <code>4242 4242 4242 4242</code>), nunca una tarjeta real.
</div>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errores as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" novalidate autocomplete="off">
    <?= csrf_campo() ?>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header"><h5 class="card-title mb-0">Método de pago</h5></div>
                <div class="card-body">

                    <?php foreach (Pago::METODOS as $clave => $nombre): ?>
                        <label class="pay-option">
                            <input type="radio" name="metodo" value="<?= $clave ?>" <?= $metodo === $clave ? 'checked' : '' ?>>
                            <i class="bi <?= icono_metodo($clave) ?>"></i>
                            <span>
                                <strong><?= htmlspecialchars($nombre) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($descripciones[$clave]) ?></small>
                            </span>
                        </label>
                    <?php endforeach; ?>

                    <!-- Tarjeta -->
                    <div class="pay-panel" data-metodo="tarjeta">
                        <div class="card-preview">
                            <div class="cp-top">
                                <i class="bi bi-credit-card-2-front"></i>
                                <span class="cp-brand" id="prevMarca">TARJETA</span>
                            </div>
                            <div class="cp-number" id="prevNumero">•••• •••• •••• ••••</div>
                            <div class="cp-row">
                                <span id="prevNombre">NOMBRE APELLIDO</span>
                                <span id="prevVenc">MM/AA</span>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Nombre en la tarjeta</label>
                                <input type="text" name="tarjeta_nombre" id="tarjeta_nombre" class="form-control"
                                       maxlength="60" autocomplete="cc-name"
                                       value="<?= htmlspecialchars($nombreTarjeta) ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Número de tarjeta</label>
                                <input type="text" name="tarjeta_numero" id="tarjeta_numero" class="form-control"
                                       inputmode="numeric" maxlength="23" placeholder="1234 5678 9012 3456"
                                       autocomplete="cc-number">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Vencimiento</label>
                                <input type="text" name="tarjeta_venc" id="tarjeta_venc" class="form-control"
                                       inputmode="numeric" maxlength="5" placeholder="MM/AA" autocomplete="cc-exp">
                            </div>
                            <div class="col-6">
                                <label class="form-label">CVV</label>
                                <input type="password" name="tarjeta_cvv" id="tarjeta_cvv" class="form-control"
                                       inputmode="numeric" maxlength="4" placeholder="•••" autocomplete="cc-csc">
                            </div>
                        </div>
                        <div class="form-text mt-2">
                            <i class="bi bi-shield-lock"></i> El número completo y el CVV no se guardan. Solo se conserva la marca y los últimos 4 dígitos.
                        </div>
                    </div>

                    <!-- Transferencia -->
                    <div class="pay-panel" data-metodo="transferencia">
                        <p class="mb-2"><strong>Datos para transferir (ejemplo de demostración):</strong></p>
                        <ul class="list-unstyled mb-2">
                            <li><i class="bi bi-bank"></i> Banco: Banco BookManager</li>
                            <li><i class="bi bi-hash"></i> Cuenta: 000-123456-7</li>
                            <li><i class="bi bi-person"></i> Titular: BookManager Librería</li>
                        </ul>
                        <p class="text-muted small mb-0">
                            Al confirmar, tu pedido recibe una referencia y queda <strong>pendiente de pago</strong>
                            hasta que el administrador confirme la transferencia.
                        </p>
                    </div>

                    <!-- Efectivo -->
                    <div class="pay-panel" data-metodo="efectivo">
                        <p class="mb-0">
                            Pagas en efectivo cuando recibes o retiras tu pedido. El pedido queda
                            <strong>pendiente de pago</strong> hasta que se confirme.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><h5 class="card-title mb-0">Tu pedido</h5></div>
                <div class="card-body">
                    <?php foreach ($comprables as $i): ?>
                        <div class="summary-line">
                            <span><?= htmlspecialchars($i['titulo']) ?> <span class="text-muted">× <?= $i['cantidad'] ?></span></span>
                            <span><?= dinero($i['subtotal']) ?></span>
                        </div>
                    <?php endforeach; ?>
                    <div class="summary-line summary-total"><span>Total</span><span><?= dinero($total) ?></span></div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">
                        <i class="bi bi-lock"></i> Confirmar y pagar <?= dinero($total) ?>
                    </button>
                    <a href="index.php" class="btn btn-secondary w-100 mt-2">Volver al carrito</a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
// Mostrar el panel del método elegido
function mostrarPanel() {
    const elegido = document.querySelector('input[name="metodo"]:checked');
    const valor = elegido ? elegido.value : 'tarjeta';
    document.querySelectorAll('.pay-panel').forEach(function (panel) {
        panel.classList.toggle('show', panel.dataset.metodo === valor);
    });
}
document.querySelectorAll('input[name="metodo"]').forEach(function (r) {
    r.addEventListener('change', mostrarPanel);
});
mostrarPanel();

// Vista previa de la tarjeta
const campoNumero = document.getElementById('tarjeta_numero');
const campoNombre = document.getElementById('tarjeta_nombre');
const campoVenc   = document.getElementById('tarjeta_venc');
const campoCvv    = document.getElementById('tarjeta_cvv');

function marcaDe(d) {
    if (/^4/.test(d)) return 'VISA';
    if (/^(5[1-5]|2[2-7])/.test(d)) return 'MASTERCARD';
    if (/^3[47]/.test(d)) return 'AMEX';
    return 'TARJETA';
}

campoNumero.addEventListener('input', function () {
    const d = campoNumero.value.replace(/\D/g, '').slice(0, 19);
    campoNumero.value = d.replace(/(.{4})/g, '$1 ').trim();
    const relleno = d + '•'.repeat(Math.max(0, 16 - d.length));
    document.getElementById('prevNumero').textContent = relleno.replace(/(.{4})/g, '$1 ').trim();
    document.getElementById('prevMarca').textContent = marcaDe(d);
});

campoNombre.addEventListener('input', function () {
    document.getElementById('prevNombre').textContent = campoNombre.value.toUpperCase() || 'NOMBRE APELLIDO';
});

campoVenc.addEventListener('input', function () {
    let d = campoVenc.value.replace(/\D/g, '').slice(0, 4);
    if (d.length >= 3) d = d.slice(0, 2) + '/' + d.slice(2);
    campoVenc.value = d;
    document.getElementById('prevVenc').textContent = d || 'MM/AA';
});

campoCvv.addEventListener('input', function () {
    campoCvv.value = campoCvv.value.replace(/\D/g, '').slice(0, 4);
});

campoNombre.dispatchEvent(new Event('input'));
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>