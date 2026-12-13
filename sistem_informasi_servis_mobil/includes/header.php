<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir  = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' - ' : '' ?>SIM Bengkel Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3 no-print" id="sidebarMenu">
            <a href="<?= BASE_URL ?>/index.php" class="d-flex align-items-center mb-3 text-white text-decoration-none">
                <i class="bi bi-car-front-fill fs-3 text-primary me-2"></i>
                <div>
                    <span class="fs-5 fw-bold d-block lh-1">SIM BENGKEL</span>
                    <small class="text-secondary" style="font-size: 11px;">Laporan Servis Mobil</small>
                </div>
            </a>
            <hr class="border-secondary">
            <ul class="nav flex-column">
                <?php if (has_permission('dashboard_view')): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'index.php' && !in_array($current_dir, ['pelanggan','kendaraan','layanan','transaksi','laporan','rbac'])) ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <?php endif; ?>

                <?php if (has_permission('pelanggan_crud') || has_permission('kendaraan_crud') || has_permission('layanan_crud')): ?>
                <li class="nav-item mt-2">
                    <small class="text-uppercase text-secondary px-3 fw-bold" style="font-size: 11px;">Master Data</small>
                </li>
                <?php endif; ?>

                <?php if (has_permission('pelanggan_crud')): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_dir == 'pelanggan') ? 'active' : '' ?>" href="<?= BASE_URL ?>/pelanggan/index.php">
                        <i class="bi bi-people me-2"></i> Data Pelanggan
                    </a>
                </li>
                <?php endif; ?>

                <?php if (has_permission('kendaraan_crud')): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_dir == 'kendaraan') ? 'active' : '' ?>" href="<?= BASE_URL ?>/kendaraan/index.php">
                        <i class="bi bi-truck-front me-2"></i> Data Kendaraan
                    </a>
                </li>
                <?php endif; ?>

                <?php if (has_permission('layanan_crud')): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_dir == 'layanan') ? 'active' : '' ?>" href="<?= BASE_URL ?>/layanan/index.php">
                        <i class="bi bi-tools me-2"></i> Jasa & Sparepart
                    </a>
                </li>
                <?php endif; ?>

                <?php if (has_permission('transaksi_crud') || has_permission('laporan_view')): ?>
                <li class="nav-item mt-2">
                    <small class="text-uppercase text-secondary px-3 fw-bold" style="font-size: 11px;">Operasional</small>
                </li>
                <?php endif; ?>

                <?php if (has_permission('transaksi_crud')): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_dir == 'transaksi') ? 'active' : '' ?>" href="<?= BASE_URL ?>/transaksi/index.php">
                        <i class="bi bi-receipt-cutoff me-2"></i> Transaksi Servis
                    </a>
                </li>
                <?php endif; ?>

                <?php if (has_permission('laporan_view')): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_dir == 'laporan') ? 'active' : '' ?>" href="<?= BASE_URL ?>/laporan/index.php">
                        <i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan Transaksi
                    </a>
                </li>
                <?php endif; ?>

                <?php if (has_permission('rbac_manage')): ?>
                <li class="nav-item mt-2">
                    <small class="text-uppercase text-secondary px-3 fw-bold" style="font-size: 11px;">Keamanan Sistem</small>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_dir == 'rbac') ? 'active' : '' ?>" href="<?= BASE_URL ?>/rbac/index.php">
                        <i class="bi bi-shield-lock me-2"></i> Pengelolaan RBAC
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            <hr class="border-secondary mt-4">
            <div class="px-2">
                <div class="small text-light mb-1">
                    <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'User') ?>
                </div>
                <span class="badge bg-primary text-uppercase mb-3"><?= htmlspecialchars($_SESSION['nama_role'] ?? 'Role') ?></span>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Yakin ingin keluar?')">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4 main-content">
            <div class="d-md-none d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom no-print">
                <span class="fw-bold text-dark"><i class="bi bi-car-front-fill text-primary"></i> SIM BENGKEL</span>
                <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
                    <i class="bi bi-list"></i> Menu
                </button>
            </div>
