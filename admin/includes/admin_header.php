<?php
// Header khusus untuk halaman admin
include __DIR__ . '/../../includes/config.php';
include __DIR__ . '/../../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <style>
        .sidebar { min-height: 100vh; background-color: #343a40; }
        .sidebar .nav-link { color: rgba(255,255,255,.75); }
        .sidebar .nav-link:hover { color: #fff; }
        .sidebar .nav-link.active { color: #fff; font-weight: bold; }
    </style>
</head>
<body>
<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">Admin Panel</a>
    <div class="navbar-nav">
        <div class="nav-item text-nowrap">
            <a class="nav-link px-3" href="<?php echo BASE_URL; ?>logout.php">Logout</a>
        </div>
    </div>
</header>

<div class="container-fluid">
    <div class="row">
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link active" href="<?php echo BASE_URL; ?>admin/"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_orders.php"><i class="bi bi-box-seam"></i> Kelola Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_categories.php"><i class="bi bi-tags"></i> Kelola Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_customers.php"><i class="bi bi-people"></i> Kelola Pelanggan</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_guestbook.php"><i class="bi bi-chat-left-text"></i> Kelola Buku Tamu</a></li>
                    <li class="nav-item"><a class="nav-link" href="manage_shops.php"><i class="bi bi-shop"></i> Persetujuan Toko</a></li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-3">