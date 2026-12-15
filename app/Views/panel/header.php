<?php
$accessControl = new \App\Libraries\AccessControl();
$allowedModules = $accessControl->allowedModules((int) session()->get('id_usuario'));
$esAdministrador = $accessControl->isAdministrator((int) session()->get('id_usuario'));
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Gestion Socios CAS</title>

    <link rel="icon" type="image/png" href="<?= base_url('public/img/sarmiento_icon.png') ?>">

    <!-- Custom fonts for this template-->
    <link href="<?php echo base_url(); ?>public/js/vendor/fontawesome-free/css/all.min.css" rel="stylesheet"
        type="text/css">
    <link href="<?php echo base_url(); ?>public/css/nunito-local.css" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template-->
    <link href="<?php echo base_url(); ?>public/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>public/js/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>public/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('public/style.css') ?>">

</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center">
                <div class="sidebar-brand-icon">
                    <img src="<?= base_url('public/img/sarmiento_icon.png') ?>" alt="Logo"
                        style="width: 40px; height: 40px; border-radius: 50%;">
                </div>
                <div class="sidebar-brand-text mx-3">Gestión de Socios C.A.S</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a href="<?php echo base_url() ?>public/panel" class="nav-link">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Panel</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Registros
            </div>

            <?php if (in_array('socios', $allowedModules, true)): ?>
            <li class="nav-item">
                <a class="nav-link collapsed" href="<?php echo base_url() ?>public/socios">
                    <i class="bi bi-person-rolodex"></i>
                    <span>Socios</span>
                </a>
            </li>
            <?php endif ?>

            <?php if (in_array('zonas', $allowedModules, true)): ?>
            <li class="nav-item">
                <a class="nav-link collapsed" href="<?php echo base_url() ?>public/zonas">
                    <i class="bi bi-map-fill"></i>
                    <span>Zonas</span>
                </a>
            </li>
            <?php endif ?>

            <?php if (in_array('recaudadores', $allowedModules, true)): ?>
            <li class="nav-item">
                <a class="nav-link collapsed" href="<?php echo base_url() ?>public/recaudadores">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Recaudadores</span>
                </a>
            </li>
            <?php endif ?>

            <?php if (in_array('cajas', $allowedModules, true)): ?>
            <li class="nav-item">
                <a class="nav-link collapsed" href="<?php echo base_url() ?>public/cajas">
                    <i class="bi bi-box-fill"></i>
                    <span>Cajas</span>
                </a>
            </li>
            <?php endif ?>

            <?php if (in_array('liquidaciones', $allowedModules, true)): ?>
            <li class="nav-item">
                <a class="nav-link collapsed" href="<?php echo base_url() ?>public/liquidaciones">
                    <i class="bi bi-currency-dollar"></i>
                    <span>Liquidaciones</span>
                </a>
            </li>
            <?php endif ?>

            <?php if (in_array('usuarios', $allowedModules, true)): ?>
            <li class="nav-item">
                <a class="nav-link collapsed" href="<?php echo base_url() ?>public/usuarios">
                    <i class="bi bi-people-fill"></i>
                    <span>Usuarios</span>
                </a>
            </li>
            <?php endif ?>

            <?php if ($esAdministrador): ?>
            <li class="nav-item">
                <a class="nav-link collapsed" href="<?php echo base_url() ?>public/roles">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Roles y permisos</span>
                </a>
            </li>
            <?php endif ?>

            <?php if (in_array('planes', $allowedModules, true)): ?>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url(); ?>public/planes">
                    <i class="bi bi-card-checklist"></i> Planes
                </a>
            </li>
            <?php endif ?>

            <?php if (in_array('disciplinas', $allowedModules, true)): ?>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url(); ?>public/disciplinas">
                    <i class="bi bi-trophy-fill"></i> Disciplinas
                </a>
            </li>
            <?php endif ?>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <button type="button" class="btn btn-link text-muted" data-toggle="modal"
                            data-target="#modalCreditos">
                            <i class="fas fa-info-circle"></i>
                        </button>

                        <div class="modal fade" id="modalCreditos" tabindex="-1" role="dialog"
                            aria-labelledby="modalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">

                                    <div class="modal-header bg-primary text-white">
                                        <img src="<?= base_url('public/img/sarmiento_icon.png') ?>" alt="Logo Institución"
                                            style="width: 50px; margin-bottom: 2px;">
                                        <h5 class="modal-title" id="modalLabel">Gestión de Socios C.A.S.</h5>
                                        <button type="button" class="close text-white" data-dismiss="modal"
                                            aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>

                                    <div class="modal-body text-center">
                                        <img src="<?= base_url('public/img/instituto_icon.png') ?>" alt="Logo Institución"
                                            style="width: 80px; margin-bottom: 15px;">
                                        <h6 class="text text-muted">Instituto Superior "Gaspar L. Benavento"</h6>
                                        <h6 class="font-weight-bold text-uppercase text-primary">Tecnicatura Superior en
                                            Análisis y Desarrollo de Software</h6>
                                        <h6 class="text text-muted">Materias: Práctica Profesionalizante III & Programación III</h6>

                                        <hr>

                                        <div class="row text-left">
                                            <div class="col-md-6">
                                                <small class="text-uppercase text-muted font-weight-bold">Alumnos</small>
                                                <ul class="list-unstyled mt-2">
                                                    <li><i class="fas fa-code text-primary"></i> Padularrosa, Valentin</li>
                                                    <li><i class="fas fa-code text-primary"></i> Alonso, Santino</li>
                                                    <li><i class="fas fa-code text-primary"></i> Arreseygor, Gonzalo</li>
                                                </ul>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-uppercase text-muted font-weight-bold">Docente</small>
                                                <ul class="list-unstyled mt-2">
                                                    <li><i class="fas fa-chalkboard-teacher text-success"></i> Prof.
                                                        Delfor Castro</li>
                                                </ul>
                                            </div>
                                            <div class="row text-left">
                                                <div class="col-md-6">
                                                    <small class="text-uppercase text-muted font-weight-bold">Alumnos Egresados 2025</small>
                                                    <ul class="list-unstyled mt-2">
                                                        <li><i class="fas fa-code text-primary"></i> Almada, Santiago</li>
                                                        <li><i class="fas fa-code text-primary"></i> Balista, Berenice</li>
                                                        <li><i class="fas fa-code text-primary"></i> Feling, Danilo</li>
                                                        <li><i class="fas fa-code text-primary"></i> Mansilla, Diego</li>
                                                        <li><i class="fas fa-code text-primary"></i> Nuñez, Alesio</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer bg-light d-flex justify-content-between">
                                        <small class="text-muted">Victoria, Entre Ríos - 2026</small>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <!-- usuario usuario --><?php echo session()->get('usuario'); ?>
                                </span>
                                <img class="img-profile rounded-circle"
                                    src="<?php echo base_url(); ?>public/img/undraw_profile.svg">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Cerrar Sesión
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">
                            <?php echo $titulo; ?>
                        </h1>
                    </div>