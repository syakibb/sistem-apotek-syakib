<?php 
// 1. PATH SISTEM FILE (Untuk require/include PHP)
// __DIR__ selalu mengunci posisi di folder 'includes' saat ini.
// dirname(__DIR__) akan naik 1 level ke folder utama proyek.
define('ROOT_PATH', dirname(__DIR__) . '/');

// Panggil file konfigurasi secara absolut
require_once ROOT_PATH . 'config/Database.php'; 

// 2. URL BROWSER (Untuk link CSS, JS, Gambar, dan href)
$host = $_SERVER['HTTP_HOST'];
define('BASE_URL', 'http://' . $host . '/faktur_penjualan/');

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: " . BASE_URL . "login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Apotek Syakib</title>
    <link href="<?= BASE_URL; ?>asset/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="<?= BASE_URL; ?>asset/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">
    <div id="wrapper">
        
        <ul class="navbar-nav bg-gradient-success sidebar sidebar-dark accordion" id="accordionSidebar">
            
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= BASE_URL; ?>dashboard.php">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-clinic-medical"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Apotek Syakib</div>
            </a>
            
            <hr class="sidebar-divider my-0">
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>dashboard.php"><i class="fas fa-fw fa-home"></i> <span>Beranda</span></a></li>
            
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Master Data</div>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>modul_perusahaan/index.php"><i class="fas fa-fw fa-building"></i> <span>Kelola Data Perusahaan</span></a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>modul_customer/index.php"><i class="fas fa-fw fa-users"></i> <span>Kelola Data Customer</span></a></li>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>modul_produk/index.php"><i class="fas fa-fw fa-pills"></i> <span>Kelola Data Produk</span></a></li>
            
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Transaksi</div>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL; ?>modul_penjualan/index.php"><i class="fas fa-fw fa-shopping-cart"></i> <span>Kelola Data Penjualan</span></a></li>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    
                    <div class="navbar-brand mr-auto font-weight-bold text-success pl-3">
                        Apotek Syakib
                    </div>

                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Syakib Binnur (Apoteker)</span>
                                <img class="img-profile rounded-circle" src="<?= BASE_URL; ?>asset/img/undraw_profile.svg">
                            </a>
                            
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#" onclick="confirmLogout(event)">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>

                <div class="container-fluid">