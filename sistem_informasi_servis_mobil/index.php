<?php
require_once 'config/koneksi.php';
require_once 'config/auth.php';
require_permission('dashboard_view');
$page_title = "Dashboard";

$total_pelanggan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM pelanggan"))['jml'];
$total_kendaraan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM kendaraan"))['jml'];
$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM transaksi_servis"))['jml'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_biaya), 0) AS total FROM transaksi_servis WHERE status_servis = 'Lunas'"))['total'];

$recent_trx = mysqli_query($conn, "
    SELECT t.*, k.no_polisi, k.merk, k.tipe_mobil, p.nama_pelanggan 
    FROM transaksi_servis t
    JOIN kendaraan k ON t.id_kendaraan = k.id_kendaraan
    JOIN pelanggan p ON k.id_pelanggan = p.id_pelanggan
    ORDER BY t.tanggal_servis DESC, t.id_transaksi DESC
    LIMIT 5
");

include 'includes/header.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-4 border-bottom">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Sistem Servis Mobil</h3>
        <small class="text-muted">Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong> (Role: <span class="text-uppercase fw-bold text-primary"><?= htmlspecialchars($_SESSION['nama_role']) ?></span>)</small>
    </div>
    <?php if (has_permission('transaksi_crud')): ?>
    <a href="transaksi/tambah.php" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
    </a>
    <?php endif; ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card card-stat bg-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Total Pendapatan (Lunas)</span>
                    <h4 class="fw-bold text-success mb-0 mt-1"><?= format_rupiah($total_pendapatan) ?></h4>
                </div>
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-stat bg-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Total Transaksi Servis</span>
                    <h4 class="fw-bold text-primary mb-0 mt-1"><?= $total_transaksi ?> Nota</h4>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3">
                    <i class="bi bi-receipt fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-stat bg-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Unit Kendaraan Terdaftar</span>
                    <h4 class="fw-bold text-info mb-0 mt-1"><?= $total_kendaraan ?> Mobil</h4>
                </div>
                <div class="bg-info bg-opacity-10 text-info p-3 rounded-3">
                    <i class="bi bi-car-front fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-stat bg-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small">Total Pelanggan</span>
                    <h4 class="fw-bold text-warning mb-0 mt-1"><?= $total_pelanggan ?> Orang</h4>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3">
                    <i class="bi bi-people fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Transaksi Servis Terbaru</h6>
        <?php if (has_permission('laporan_view')): ?>
        <a href="laporan/index.php" class="btn btn-sm btn-outline-primary">Lihat Laporan Lengkap</a>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">No. Faktur</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Kendaraan</th>
                        <th>Mekanik</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($recent_trx)): ?>
                    <tr>
                        <td class="ps-3 fw-semibold text-primary"><?= htmlspecialchars($row['no_faktur']) ?></td>
                        <td><?= tanggal_indo($row['tanggal_servis']) ?></td>
                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                        <td>
                            <span class="badge bg-dark"><?= htmlspecialchars($row['no_polisi']) ?></span>
                            <small class="text-muted d-block"><?= htmlspecialchars($row['merk'] . ' ' . $row['tipe_mobil']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($row['nama_mekanik']) ?></td>
                        <td class="fw-bold"><?= format_rupiah($row['total_biaya']) ?></td>
                        <td>
                            <?php $badge = $row['status_servis'] == 'Lunas' ? 'bg-success' : ($row['status_servis'] == 'Selesai' ? 'bg-info' : 'bg-warning text-dark'); ?>
                            <span class="badge <?= $badge ?>"><?= $row['status_servis'] ?></span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
