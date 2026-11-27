<?php
/**
 * Formulario de equipo (12 campos) compartido por crear.php y editar.php.
 * Variables esperadas: $data (valores), $errors (errores por campo), $action, $submitLabel.
 */
declare(strict_types=1);

$v = fn(string $k) => e($data[$k] ?? '');
$inv = fn(string $k) => isset($errors[$k]) ? ' is-invalid' : '';
$fb = function (string $k, string $hint) use ($errors) {
    $msg = $errors[$k] ?? $hint;
    return '<div class="invalid-feedback">' . e($msg) . '</div>';
};
?>
<form method="post" action="<?= e($action) ?>" class="needs-validation" novalidate>
    <?= csrf_field() ?>
    <div class="card shadow-sm mb-3">
        <div class="card-header fw-semibold"><i class="bi bi-flag-fill me-1"></i><?= e(t('form.seccion_identidad')) ?></div>
        <div class="card-body row g-3">
            <div class="col-md-8">
                <label for="nombre" class="form-label"><?= e(t('campo.nombre')) ?> <span class="text-danger">*</span></label>
                <input type="text" class="form-control<?= $inv('nombre') ?>" id="nombre" name="nombre" value="<?= $v('nombre') ?>"
                       required minlength="3" maxlength="60" placeholder="<?= e(t('ph.nombre')) ?>">
                <?= $fb('nombre', t('val.nombre')) ?>
            </div>
            <div class="col-md-4">
                <label for="tag" class="form-label"><?= e(t('campo.tag')) ?> <span class="text-danger">*</span></label>
                <input type="text" class="form-control text-uppercase<?= $inv('tag') ?>" id="tag" name="tag" value="<?= $v('tag') ?>"
                       required pattern="[A-Za-z0-9]{2,5}" maxlength="5" placeholder="<?= e(t('ph.tag')) ?>">
                <?= $fb('tag', t('val.tag')) ?>
            </div>
            <div class="col-md-6">
                <label for="juego" class="form-label"><?= e(t('campo.juego')) ?> <span class="text-danger">*</span></label>
                <select class="form-select<?= $inv('juego') ?>" id="juego" name="juego" required>
                    <option value=""><?= e(t('ph.seleccione')) ?></option>
                    <?php foreach (JUEGOS as $j): ?><option value="<?= e($j) ?>" <?= ($data['juego'] ?? '') === $j ? 'selected' : '' ?>><?= e($j) ?></option><?php endforeach; ?>
                </select>
                <?= $fb('juego', t('val.select')) ?>
            </div>
            <div class="col-md-6">
                <label for="region" class="form-label"><?= e(t('campo.region')) ?> <span class="text-danger">*</span></label>
                <select class="form-select<?= $inv('region') ?>" id="region" name="region" required>
                    <option value=""><?= e(t('ph.seleccione')) ?></option>
                    <?php foreach (REGIONES as $r): ?><option value="<?= e($r) ?>" <?= ($data['region'] ?? '') === $r ? 'selected' : '' ?>><?= e(t('region.' . $r)) ?></option><?php endforeach; ?>
                </select>
                <?= $fb('region', t('val.select')) ?>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header fw-semibold"><i class="bi bi-person-badge-fill me-1"></i><?= e(t('form.seccion_contacto')) ?></div>
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label for="capitan" class="form-label"><?= e(t('campo.capitan')) ?> <span class="text-danger">*</span></label>
                <input type="text" class="form-control<?= $inv('capitan') ?>" id="capitan" name="capitan" value="<?= $v('capitan') ?>"
                       required minlength="3" maxlength="60" placeholder="<?= e(t('ph.capitan')) ?>">
                <?= $fb('capitan', t('val.capitan')) ?>
            </div>
            <div class="col-md-6">
                <label for="correo_contacto" class="form-label"><?= e(t('campo.correo')) ?> <span class="text-danger">*</span></label>
                <input type="email" class="form-control<?= $inv('correo_contacto') ?>" id="correo_contacto" name="correo_contacto" value="<?= $v('correo_contacto') ?>"
                       required maxlength="120" placeholder="<?= e(t('ph.correo')) ?>">
                <?= $fb('correo_contacto', t('val.correo')) ?>
            </div>
            <div class="col-md-4">
                <label for="fecha_fundacion" class="form-label"><?= e(t('campo.fundacion')) ?> <span class="text-danger">*</span></label>
                <input type="date" class="form-control<?= $inv('fecha_fundacion') ?>" id="fecha_fundacion" name="fecha_fundacion" value="<?= $v('fecha_fundacion') ?>"
                       required min="2000-01-01" max="<?= date('Y-m-d') ?>">
                <?= $fb('fecha_fundacion', t('val.fecha_fund')) ?>
            </div>
            <div class="col-md-4">
                <label for="num_jugadores" class="form-label"><?= e(t('campo.jugadores')) ?> <span class="text-danger">*</span></label>
                <input type="number" class="form-control<?= $inv('num_jugadores') ?>" id="num_jugadores" name="num_jugadores" value="<?= $v('num_jugadores') ?>"
                       required min="1" max="10" step="1">
                <?= $fb('num_jugadores', t('val.jugadores')) ?>
            </div>
            <div class="col-md-4">
                <label for="estado" class="form-label"><?= e(t('campo.estado')) ?> <span class="text-danger">*</span></label>
                <select class="form-select<?= $inv('estado') ?>" id="estado" name="estado" required>
                    <?php foreach (ESTADOS as $s): ?><option value="<?= e($s) ?>" <?= ($data['estado'] ?? 'activo') === $s ? 'selected' : '' ?>><?= e(t('enum.' . $s)) ?></option><?php endforeach; ?>
                </select>
                <?= $fb('estado', t('val.select')) ?>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header fw-semibold"><i class="bi bi-graph-up-arrow me-1"></i><?= e(t('form.seccion_competitivo')) ?></div>
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label for="ranking_elo" class="form-label"><?= e(t('campo.elo')) ?> <span class="text-danger">*</span></label>
                <input type="number" class="form-control<?= $inv('ranking_elo') ?>" id="ranking_elo" name="ranking_elo" value="<?= $v('ranking_elo') ?>"
                       required min="0" max="4000" step="1">
                <?= $fb('ranking_elo', t('val.elo')) ?>
            </div>
            <div class="col-md-6">
                <label for="presupuesto_usd" class="form-label"><?= e(t('campo.presupuesto')) ?> <span class="text-danger">*</span></label>
                <div class="input-group has-validation">
                    <span class="input-group-text">USD $</span>
                    <input type="number" class="form-control<?= $inv('presupuesto_usd') ?>" id="presupuesto_usd" name="presupuesto_usd" value="<?= $v('presupuesto_usd') ?>"
                           required min="0" max="99999999.99" step="0.01">
                    <?= $fb('presupuesto_usd', t('val.presupuesto')) ?>
                </div>
            </div>
            <div class="col-12">
                <label for="descripcion" class="form-label"><?= e(t('campo.descripcion')) ?></label>
                <textarea class="form-control<?= $inv('descripcion') ?>" id="descripcion" name="descripcion" rows="3" maxlength="1000"
                          placeholder="<?= e(t('ph.descripcion')) ?>"><?= $v('descripcion') ?></textarea>
                <div class="form-text"><span class="js-count" data-for="descripcion">0</span>/1000</div>
                <?= $fb('descripcion', t('val.descripcion')) ?>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i><?= e(t('btn.cancelar')) ?></a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i><?= e($submitLabel) ?></button>
    </div>
</form>
