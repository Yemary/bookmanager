<?php
$d = $datos ?? [];
$v = fn(string $campo): string => htmlspecialchars((string) ($d[$campo] ?? ''));
$fechaValor = htmlspecialchars(substr((string) ($d['fecha_pub'] ?? ''), 0, 10));
$estadoActual = $d['estado'] ?? 'disponible';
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
                    <label class="form-label">Código (6 caracteres)</label>
                    <input type="text" name="id_titulo" class="form-control" maxlength="6"
                           value="<?= $v('id_titulo') ?>" <?= $esNuevo ? '' : 'readonly' ?>>
                </div>
                <div class="col-md-9">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control" maxlength="60"
                           value="<?= $v('titulo') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Género</label>
                    <select name="tipo" class="form-select">
                        <option value="">-- Selecciona --</option>
                        <?php foreach (Titulo::TIPOS as $tipo): ?>
                            <option value="<?= $tipo ?>" <?= ($d['tipo'] ?? '') === $tipo ? 'selected' : '' ?>>
                                <?= htmlspecialchars(etiqueta_tipo($tipo)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Editorial</label>
                    <select name="id_pub" class="form-select">
                        <option value="">-- Selecciona --</option>
                        <?php foreach ($publicadores as $p): ?>
                            <option value="<?= htmlspecialchars($p['id_pub']) ?>"
                                <?= ($d['id_pub'] ?? '') === $p['id_pub'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nombre_pub']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Estado del libro</label>
                    <select name="estado" class="form-select">
                        <?php foreach (Titulo::ESTADOS as $estado): ?>
                            <option value="<?= $estado ?>" <?= $estadoActual === $estado ? 'selected' : '' ?>>
                                <?= htmlspecialchars(etiqueta_estado($estado)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Contrato</label>
                    <select name="contrato" class="form-select">
                        <option value="1" <?= ($d['contrato'] ?? '1') === '1' ? 'selected' : '' ?>>Sí</option>
                        <option value="0" <?= ($d['contrato'] ?? '1') === '0' ? 'selected' : '' ?>>No</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" min="0" name="precio" class="form-control"
                           value="<?= $v('precio') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Avance</label>
                    <input type="number" step="0.01" min="0" name="avance" class="form-control"
                           value="<?= $v('avance') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Total de ventas</label>
                    <input type="number" step="1" min="0" name="total_ventas" class="form-control"
                           value="<?= $v('total_ventas') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha de publicación</label>
                    <input type="date" name="fecha_pub" class="form-control" value="<?= $fechaValor ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" rows="3" class="form-control" maxlength="255"><?= $v('notas') ?></textarea>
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