<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif ?>
<?php if (session()->getFlashdata('mensaje')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('mensaje')) ?></div>
<?php endif ?>

<p class="text-gray-800">Los permisos se asignan por acción para cada módulo. La cuenta administradora puede gestionar roles y asignarlos a los usuarios.</p>
<a class="btn btn-primary mb-3" href="<?= base_url('public/roles/nuevo') ?>">Crear rol</a>

<div class="table-responsive">
    <table class="table table-hover table-bordered" id="contenido-lista">
        <thead class="thead-light">
            <tr>
                <th>Rol</th>
                <th>Permisos asignados</th>
                <th>Usuarios</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($roles as $role): ?>
                <?php $esAdmin = (int) ($role['es_administrador'] ?? 0) === 1; ?>
                <tr>
                    <td>
                        <?= esc($role['nombre']) ?>
                        <?php if ($esAdmin): ?>
                            <span class="badge badge-primary text-white font-weight-bold ml-1 px-2 py-1">Protegido</span>
                        <?php endif ?>
                    </td>
                    <td>
                        <?php
                        $labels = [];
                        foreach (($role['permisos'] ?? []) as $permission) {
                            $labels[$permission['modulo']][] = \App\Libraries\AccessControl::actions()[$permission['accion']] ?? $permission['accion'];
                        }
                        foreach ($labels as $module => $actions) {
                            $moduleLabel = \App\Libraries\AccessControl::modules()[$module] ?? $module;
                            echo '<strong>' . esc($moduleLabel) . ':</strong> ' . esc(implode(', ', $actions)) . '<br>';
                        }
                        ?>
                    </td>
                    <td><?= (int) ($role['usuarios_asignados'] ?? 0) ?></td>
                    <td>
                        <?php if (!$esAdmin): ?>
                            <a class="btn btn-warning btn-sm" href="<?= base_url('public/roles/editar/' . (int) $role['id']) ?>">Editar</a>
                            <?php if ((int) ($role['usuarios_asignados'] ?? 0) === 0): ?>
                                <form class="d-inline" method="post" action="<?= base_url('public/roles/borrar/' . (int) $role['id']) ?>"
                                    onsubmit="return confirm('¿Borrar este rol?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-danger btn-sm" type="submit">Borrar</button>
                                </form>
                            <?php endif ?>
                        <?php else: ?>
                            <span class="text-muted small">Sin acciones</span>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>