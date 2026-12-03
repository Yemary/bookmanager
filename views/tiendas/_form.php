<?php
$d = $datos ?? [];
$v = fn(string $campo): string => htmlspecialchars($d[$campo] ?? '');
?>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errores as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" novalidate>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Código (4 caracteres)</label>
                    <input type="text" name="id_tienda" class="form-control" maxlength="4"
                           value="<?= $v('id_tienda') ?>" <?= $esNuevo ? '' : 'readonly' ?>>
                </div>
                <div class="col-md-9">
                    <label class="form-label">Nombre de la tienda</label>
                    <input type="text" name="nombre_tienda" class="form-control" maxlength="40"
                           value="<?= $v('nombre_tienda') ?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direcc_tienda" class="form-control" maxlength="40"
                           value="<?= $v('direcc_tienda') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" class="form-control" maxlength="15"
                           value="<?= $v('ciudad') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado" class="form-control" maxlength="2" placeholder="CA"
                           value="<?= $v('estado') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">País</label>
                    <input type="text" name="pais" class="form-control" maxlength="3" placeholder="USA"
                           value="<?= $v('pais') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Código postal</label>
                    <input type="text" name="cod_postal" class="form-control" maxlength="5"
                           value="<?= $v('cod_postal') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Términos</label>
                    <input type="text" name="terminos" class="form-control" maxlength="6" placeholder="Net 30"
                           value="<?= $v('terminos') ?>">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Guardar
                </button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>