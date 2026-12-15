<?php
$nombre = old('nombre', $rol['nombre'] ?? '');
$seleccionados = old('permisos', $permisosSeleccionados ?? []);
if (!is_array($seleccionados)) {
    $seleccionados = [];
}
?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif ?>

<form method="post" action="<?= base_url('public/roles/' . $accion) ?>">
    <?= csrf_field() ?>
    <div class="form-group mb-3">
        <label for="nombre">Nombre del rol</label>
        <input class="form-control" type="text" id="nombre" name="nombre" maxlength="80" required value="<?= esc($nombre) ?>">
    </div>

    <fieldset class="mb-3">
        <legend class="h6 font-weight-bold">Permisos por módulo y acción</legend>
        <p class="form-text text-muted">Ver permite consultar el módulo; Crear, Editar y Eliminar habilitan esas acciones. El administrador conserva acceso completo.</p>
        <?php foreach ($modulos as $key => $label): ?>
            <?php
            $selectedActions = $seleccionados[$key] ?? [];
            if (!is_array($selectedActions)) {
                $selectedActions = [];
            }
            ?>
            <div class="card mb-2 shadow-sm">
                <div class="card-header font-weight-bold"><?= esc($label) ?></div>
                <div class="card-body d-flex flex-wrap">
                    <?php foreach ($acciones as $accionKey => $accionLabel): ?>
                        <div class="form-check mr-4 mb-1">
                            <input class="form-check-input" type="checkbox"
                                name="permisos[<?= esc($key) ?>][]"
                                value="<?= esc($accionKey) ?>"
                                id="permiso-<?= esc($key) ?>-<?= esc($accionKey) ?>"
                                <?= in_array($accionKey, $selectedActions, true) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="permiso-<?= esc($key) ?>-<?= esc($accionKey) ?>">
                                <?= esc($accionLabel) ?>
                            </label>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        <?php endforeach ?>
    </fieldset>

    <button class="btn btn-success" type="submit">Guardar</button>
    <a class="btn btn-secondary ml-1" href="<?= base_url('public/roles') ?>">Cancelar</a>
</form>