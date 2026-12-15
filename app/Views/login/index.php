<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= esc($titulo ?? 'Iniciar Sesión'); ?></title>

    <link href="<?= base_url('public/js/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url('public/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('public/css/custom.css'); ?>" rel="stylesheet">
</head>
<body class="bg-gradient-primary">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">¡Bienvenido!</h1>
                            </div>

                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')); ?></div>
                            <?php endif; ?>

                            <form class="user" action="<?= base_url('public/login/validar'); ?>" method="post">
                                <?= csrf_field(); ?>
                                <div class="form-group mb-3">
                                    <input type="text" class="form-control form-control-user"
                                        id="username" name="username"
                                        value="<?= esc(old('username', '')); ?>"
                                        placeholder="Ingresar usuario..." required>
                                </div>
                                <div class="form-group mb-3">
                                    <input type="password" class="form-control form-control-user"
                                        id="clave" name="clave"
                                        placeholder="Contraseña" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Ingresar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('public/js/vendor/jquery/jquery.min.js'); ?>"></script>
    <script src="<?= base_url('public/js/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
    <script src="<?= base_url('public/js/sb-admin-2.min.js'); ?>"></script>
</body>
</html>