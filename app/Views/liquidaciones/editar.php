<?php
$liqActual = $liquidacion[0];
$idLiq = $liqActual['id'];
?>

<div class="mb-3 d-flex flex-wrap gap-2">
    <a href="<?= base_url('public/liquidaciones/ver/' . $idLiq); ?>" class="btn btn-sm btn-info" title="Vista previa">👁️ Vista previa</a>
    <a href="<?= base_url('public/liquidaciones/editar/' . $idLiq); ?>" class="btn btn-sm btn-warning" title="Editar">✏️ Editar</a>
    <a href="<?= base_url('public/liquidaciones/pagar/' . $idLiq); ?>" class="btn btn-sm btn-success" title="Pagar">💵 Pagar</a>
    <a href="<?= base_url('public/liquidaciones/eliminar/' . $idLiq); ?>" class="btn btn-sm btn-danger" title="Borrar"
        onclick="return confirm('¿Seguro que querés borrar esta liquidación?');">🗑️ Borrar</a>
</div>

<form action="<?= base_url('public/liquidaciones/actualizar/' . $idLiq); ?>" method="post">
    <?= csrf_field(); ?>

    <div class="mb-3">
        <label class="form-label" for="id_plan">Plan <span class="text-danger">*</span></label>
        <select class="form-control" id="id_plan" name="id_plan" required>
            <option value="">Seleccione un plan...</option>
            <?php foreach ($planes as $plan) { ?>
                <option value="<?= esc($plan['id']); ?>"
                    <?= (string) ($planSeleccionado ?? '') === (string) $plan['id'] ? 'selected' : ''; ?>>
                    <?= esc($plan['nombre']); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label" for="monto">Monto <span class="text-danger">*</span></label>
        <input class="form-control" type="number" step="0.01" min="0.01" name="monto" id="monto"
            value="<?= esc($montoTotal ?? ''); ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="fecha_liquidacion">Fecha liquidación <span class="text-danger">*</span></label>
        <input class="form-control" type="date" name="fecha_liquidacion" id="fecha_liquidacion"
            value="<?= esc($fechaLiquidacion ?? date('Y-m-d')); ?>" required>
        <small class="form-text text-muted">Fecha de impacto de la liquidación.</small>
    </div>

    <div class="mb-3">
        <label class="form-label" for="fecha_vencimiento">Fecha de Vencimiento</label>
        <input class="form-control" type="date" name="fecha_vencimiento" id="fecha_vencimiento"
            value="<?= esc($fechaVencimiento ?? ''); ?>">
    </div>

    <?php if (session()->getFlashdata('error')) { ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')); ?></div>
    <?php } ?>

    <button class="btn btn-success" type="submit">💾 Guardar</button>
    <a class="btn btn-danger" href="<?= base_url('public/liquidaciones'); ?>">Cancelar</a>
</form>