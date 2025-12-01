<?php if(!isset($_SESSION['login'])){ header("Location: index.php"); exit; } ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir Kalcer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f2f5; }
        .navbar { background: #2c3e50; }
        .navbar-brand { font-weight: 600; letter-spacing: 1px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: 0.3s; }
        .card:hover { transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        .sidebar-link { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 10px; margin-bottom: 5px; }
        .sidebar-link:hover, .sidebar-link.active { background-color: #4e54c8; color: white; }
        .sidebar-link i { margin-right: 10px; }
        .btn-custom { background: linear-gradient(45deg, #4e54c8, #8f94fb); color: white; border: none; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark py-3 shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php"><i class="bi bi-shop me-2"></i> KASIR Kalcer</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link text-white" href="kasir.php"><i class="bi bi-cart-fill"></i> MENU KASIR</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card p-3">
                <div class="text-center mb-3">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=random" class="rounded-circle mb-2" width="60">
                    <h6 class="fw-bold">Kasier</h6>
                </div>
                <hr>
                <a href="dashboard.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="produk.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='produk.php'?'active':'' ?>"><i class="bi bi-box-seam"></i> Produk & Stok</a>
                <a href="pelanggan.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='pelanggan.php'?'active':'' ?>"><i class="bi bi-people"></i> Pelanggan</a>
                <a href="riwayat.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='riwayat.php'?'active':'' ?>"><i class="bi bi-clock-history"></i> Riwayat Transaksi</a>
                <a href="kasir.php" class="sidebar-link mt-3 bg-warning text-dark fw-bold"><i class="bi bi-basket"></i> KASIR / POS</a>
                <a href="logout.php" class="sidebar-link mt-3 text-danger fw-bold"><i class="bi bi-box-arrow-left"></i> Logout</a>
                <a href="users.php" class="sidebar-link <?= basename($_SERVER['PHP_SELF'])=='users.php'?'active':'' ?>"><i class="bi bi-person-badge"></i> Kelola Admin</a>
            </div>
        </div>
        
        <div class="col-md-9">