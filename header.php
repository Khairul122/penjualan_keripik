<?php
    include "koneksi.php";
    include "aksi.php";
    session_start();
?>
<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" href="assets/vendor/charts/chartist-bundle/chartist.css">
    <link rel="stylesheet" href="assets/vendor/charts/morris-bundle/morris.css">
    <link rel="stylesheet" href="assets/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendor/charts/c3charts/c3.css">
    <link rel="stylesheet" href="assets/vendor/fonts/flag-icon-css/flag-icon.min.css">
    <title>Pisang Salay Keripik Balado Dua Putri</title>
</head>

<body>
    <!-- ============================================================== -->
    <!-- main wrapper -->
    <!-- ============================================================== -->
    <div class="dashboard-main-wrapper">
        <!-- ============================================================== -->
        <!-- navbar -->
        <!-- ============================================================== -->
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-danger fixed-top">
                <a class="navbar-brand" href="index.php">Dua Putri </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        <li class="nav-item dropdown connection">
                            <?php if(ISSET($_SESSION['id_pembeli'])) { ?>
                            <a class="nav-link" href="cart.php" role="button"> <i class="fas fa-cart-plus"></i> <sup><?php echo jumlah_belanja();?></sup> </a>
                            <?php } else { ?>
                            <a class="nav-link" href="login.php" role="button"> <i class="fas fa-cart-plus"></i> <sup>0</sup> </a>
                            <?php } ?>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <!-- ============================================================== -->
        <!-- end navbar -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- left sidebar -->
        <!-- ============================================================== -->
        <div class="nav-left-sidebar sidebar-dark">
            <div class="menu-list">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <a class="d-xl-none d-lg-none" href="" style="cursor: none;"></a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <?php if(ISSET($_SESSION['id_pembeli'])) { ?>
                        <ul class="navbar-nav flex-column">
                            <li class="nav-item ">
                                <a class="nav-link" href="index.php"><i class="fa fa-fw fas fa-home"></i>Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="keripik.php"><i class="fas fa-box-open"></i>Keripik</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="tentang.php"><i class="fas fa-shopping-cart"></i>Tentang Kami</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="konfirmasi.php"><i class="fas fa-upload"></i>Konfirmasi</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="riwayat.php"><i class="fas fa-clipboard-list"></i>Riwayat</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
                            </li>
                        </ul>
                        <?php } else { ?>
                        <ul class="navbar-nav flex-column">
                            <li class="nav-item ">
                                <a class="nav-link" href="index.php"><i class="fa fa-fw fas fa-home"></i>Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="keripik.php"><i class="fas fa-box-open"></i>Keripik</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="tentang.php"><i class="fas fa-shopping-cart"></i>Tentang Kami</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="daftar.php"><i class="fas fa-user-plus"></i>Daftar</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt"></i>Login</a>
                            </li>
                        </ul>
                        <?php } ?>
                    </div>
                </nav>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- end left sidebar -->
        <!-- ============================================================== -->