<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Movimientos - <?= esc($cajaNombre ?? 'Todas las cajas') ?></h3>
        <a class="btn btn-secondary" href="<?= base_url() ?>public/cajas">Volver</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">Listado de movimientos</div>
        <div class="card-body p-0">

            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Origen</th>
                        <th>Destino</th>
                        <th>Tipo</th>
                        <th class="text-right">DEBE</th>
                        <th class="text-right">HABER</th>
                        <th>Concepto</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($movimientos)) : ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No hay movimientos registrados.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($movimientos as $movimiento) : ?>
                            <?php
                                $tipo = strtolower(trim((string) (
                                    $movimiento['tipo'] ??
                                    $movimiento['tipo_movimiento'] ??
                                    ''
                                )));

                                $monto = (float) ($movimiento['monto'] ?? 0);
                                $cajaIdActual = (int) ($cajaId ?? 0);

                                $esIngreso = $tipo === 'ingreso';
                                $esEgreso = in_array($tipo, ['egreso', 'gasto'], true);

                                // Una transferencia es ingreso en destino y egreso en origen.
                                if ($tipo === 'transferencia' && $cajaIdActual > 0) {
                                    $esIngreso = (int) ($movimiento['caja_destino_id'] ?? 0) === $cajaIdActual;
                                    $esEgreso = (int) ($movimiento['caja_origen_id'] ?? $movimiento['caja_id'] ?? 0) === $cajaIdActual;
                                }

                                $esAnulado = $tipo === 'gasto anulado';
                                $textoTipo = $tipo !== '' ? ucfirst($tipo) : 'Movimiento';

                                if ($esIngreso) {
                                    $icono = '<i class="bi bi-arrow-down-circle-fill text-success mr-1"></i>';
                                    $etiqueta = '<span class="badge badge-success text-white font-weight-bold px-2 py-1">Ingreso</span>';
                                } elseif ($esEgreso) {
                                    $icono = '<i class="bi bi-arrow-up-circle-fill text-danger mr-1"></i>';
                                    $etiqueta = '<span class="badge badge-danger text-white font-weight-bold px-2 py-1">Egreso</span>';
                                } elseif ($tipo === 'transferencia') {
                                    $icono = '<i class="bi bi-arrow-left-right text-primary mr-1"></i>';
                                    $etiqueta = '<span class="badge badge-primary text-white font-weight-bold px-2 py-1">Transferencia</span>';
                                } elseif ($esAnulado) {
                                    $icono = '<i class="bi bi-x-circle text-dark mr-1"></i>';
                                    $etiqueta = '<span class="badge badge-secondary text-white font-weight-bold px-2 py-1">Anulado</span>';
                                } else {
                                    $icono = '';
                                    $etiqueta = '<span class="badge badge-secondary text-white font-weight-bold px-2 py-1">' . esc($textoTipo) . '</span>';
                                }
                            ?>
                            <tr class="<?= $esAnulado ? 'table-secondary' : '' ?>">
                                <td><?= esc($movimiento['origen'] ?? 'Caja Central') ?></td>
                                <td><?= esc($movimiento['destino'] ?? 'Caja Central') ?></td>
                                <td><?= $icono . $etiqueta ?></td>

                                <td class="text-right text-success font-weight-bold">
                                    <?= $esIngreso ? '$' . number_format($monto, 2, ',', '.') : '—' ?>
                                </td>

                                <td class="text-right text-danger font-weight-bold">
                                    <?= $esEgreso ? '$' . number_format($monto, 2, ',', '.') : '—' ?>
                                </td>

                                <td><?= esc($movimiento['concepto'] ?? 'Movimiento de caja') ?></td>

                                <td>
                                    <?= esc(date('d/m/Y H:i', strtotime($movimiento['fecha'] ?? 'now'))) ?>
                                </td>

                                <td>
                                    <?php if (can_action('cajas', 'editar') && is_numeric($movimiento['id'] ?? null)) : ?>
                                        <a class="btn btn-sm btn-warning"
                                        href="<?= base_url('public/cajas/editar-movimiento/' . (int) $movimiento['id']) ?>"
                                        title="Editar movimiento">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    <?php endif; ?>

                                    <?php if (can_action('cajas', 'eliminar') && is_numeric($movimiento['id'] ?? null)) : ?>
                                        <form method="post"
                                            action="<?= base_url('public/cajas/borrar-movimiento/' . (int) $movimiento['id']) ?>"
                                            class="d-inline"
                                            onsubmit="return confirm('¿Seguro que deseas eliminar este movimiento?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-danger" title="Eliminar movimiento">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>