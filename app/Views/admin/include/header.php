<?php
$session = session();
if (!$session->get('admin_id')) {
    header('Location: http://localhost/code-real/admin/');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Dashboard | Real Estate </title>
    <!-- <title>Document</title> -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo base_url() ?>public/admin/assets/images/logo.png">

    <!-- Select2 css -->
    <link href="<?php echo base_url() ?>public/admin/assets/vendor/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
    
    <!-- Daterangepicker css -->
    <link rel="stylesheet" href="<?php echo base_url() ?>public/admin/assets/vendor/daterangepicker/daterangepicker.css">

    <!-- Vector Map css -->
    <link rel="stylesheet" href="<?php echo base_url() ?>public/admin/assets/vendor/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css">

    <!-- Theme Config Js -->
    <script src="<?php echo base_url() ?>public/admin/assets/js/hyper-config.js"></script>

    <!-- App css -->
    <link href="<?php echo base_url() ?>public/admin/assets/css/app-saas.min.css" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Custom css -->
    <link href="<?php echo base_url() ?>public/admin/assets/css/custom.css" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Icons css -->
    <link href="<?php echo base_url() ?>public/admin/assets/css/icons.min.css" rel="stylesheet" type="text/css" />

    <!-- Datatables css -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.css" />
    

</head>

<body>
    <!-- Begin page -->
    <div class="wrapper">


        <!-- ========== Topbar Start ========== -->
        <div class="navbar-custom topnav-navbar">
            <div class="container-fluid detached-nav">

                <!-- Topbar Logo -->
                <div class="logo-topbar">
                    <!-- Logo light -->
                    <a href="<?php echo base_url() ?>public/admin/index.php" class="logo-light">
                        <span class="logo-lg">
                            <img src="<?php echo base_url() ?>public/admin/assets/images/logo.png" alt="logo" height="52">
                        </span>
                        <span class="logo-sm">
                            <img src="<?php echo base_url() ?>public/admin/assets/images/logo.png" alt="small logo" height="22">
                        </span>
                    </a>

                    <!-- Logo Dark -->
                    <a href="<?php echo base_url() ?>public/admin/index.php" class="logo-dark">
                        <span class="logo-lg">
                            <img src="<?php echo base_url() ?>public/admin/assets/images/logo.png" alt="dark logo" height="52">
                        </span>
                        <span class="logo-sm">
                            <img src="<?php echo base_url() ?>public/admin/assets/images/logo.png" alt="small logo" height="22">
                        </span>
                    </a>
                </div>

                <!-- Sidebar Menu Toggle Button -->
                <button class="button-toggle-menu">
                    <i class="mdi mdi-menu"></i>
                </button>

                <!-- Horizontal Menu Toggle Button -->
                <button class="navbar-toggle" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                    <div class="lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </button>

                <ul class="list-unstyled topbar-menu float-end mb-0">
                    <li class="dropdown notification-list d-lg-none">
                        <a class="nav-link dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <i class="ri-search-line noti-icon"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-animated dropdown-lg p-0">
                            <form class="p-3">
                                <input type="search" class="form-control" placeholder="Search ..." aria-label="Recipient's username">
                            </form>
                        </div>
                    </li>




                    <li class="notification-list d-none d-sm-inline-block">
                        <a class="nav-link" data-bs-toggle="offcanvas" href="#theme-settings-offcanvas">
                            <i class="ri-settings-3-line noti-icon"></i>
                        </a>
                    </li>

                    <li class="notification-list d-none d-sm-inline-block">
                        <a class="nav-link" href="javascript:void(0)" id="light-dark-mode">
                            <i class="ri-moon-line noti-icon"></i>
                        </a>
                    </li>

                    <li class="notification-list d-none d-md-inline-block">
                        <a class="nav-link" href="#" data-toggle="fullscreen">
                            <i class="ri-fullscreen-line noti-icon"></i>
                        </a>
                    </li>

                    <li class="dropdown notification-list">
                        <a class="nav-link dropdown-toggle nav-user arrow-none me-0" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <span class="account-user-avatar">
                                <img src="<?php echo base_url() ?>public/admin/assets/images/logo.png" alt="user-image" class="rounded-circle">
                            </span>
                            <span>
                                <span class="account-user-name">Real Estate</span>
                                <span class="account-position">Admin</span>
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated topbar-dropdown-menu profile-dropdown">
                            <!-- item-->
                            <div class=" dropdown-header noti-title">
                                <h5 class="text-overflow m-0">Welcome !</h5>
                            </div>

                            <!-- item-->
                            <a href="<?php echo base_url() ?>admin/logout" class="dropdown-item notify-item">
                                <i class="mdi mdi-logout me-1"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </li>
                </ul>

            </div>
        </div>
        <!-- ========== Topbar End ========== -->