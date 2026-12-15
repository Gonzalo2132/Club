<br><br>
<?php if (function_exists('can_action') ? can_action('liquidaciones', 'crear') : true): ?>
    <a class="btn btn-primary" href="<?= base_url('public/liquidaciones/nuevo'); ?>">➕ Nueva Liquidacion</a>
<?php endif ?>
<br><br>

<div class="table-responsive">
    <table class="table table-hover" id="contenido-lista">
        <thead>
            <tr>
                <th>#</th>
                <th>Monto</th>
                <th>ID Plan</th>
                <th>Liquidación / Plan</th>
                <th>Fecha de Vencimiento</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($liquidaciones as $liquidacion) { ?>
                <?php $idLiq = (int) $liquidacion['id']; ?>
                <tr>
                    <td><?= $idLiq; ?></td>
                    <td>$<?= number_format((float) $liquidacion['monto'], 2, ',', '.'); ?></td>
                    <td><?= esc($liquidacion['id_plan'] ?? '-'); ?></td>
                    <td><?= esc($liquidacion['nombre_plan'] ?: $liquidacion['nombre']); ?></td>
                    <td><?= !empty($liquidacion['fecha_vencimiento']) ? esc(date('d/m/Y', strtotime($liquidacion['fecha_vencimiento']))) : '-'; ?></td>
                    <td class="text-nowrap">
                        <a class="btn btn-info btn-sm" href="<?= base_url('public/liquidaciones/ver/' . $idLiq); ?>" title="Vista previa">👁️</a>

                        <?php if (function_exists('can_action') ? can_action('liquidaciones', 'editar') : true) { ?>
                            <a class="btn btn-warning btn-sm" href="<?= base_url('public/liquidaciones/editar/' . $idLiq); ?>" title="Editar">✏️</a>
                        <?php } ?>

                        <a class="btn btn-success btn-sm" href="<?= base_url('public/liquidaciones/pagar/' . $idLiq); ?>" title="Pagar">💵</a>

                        <?php if (function_exists('can_action') ? can_action('liquidaciones', 'eliminar') : true) { ?>
                            <a class="btn btn-danger btn-sm" href="<?= base_url('public/liquidaciones/borrar/' . $idLiq); ?>" title="Borrar"
                                onclick="return confirm('¿Borrar esta liquidación?');">🗑️</a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>