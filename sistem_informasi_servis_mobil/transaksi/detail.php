<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';
require_permission('transaksi_crud');
$page_title = "Nota Transaksi Servis";

$id = (int)($_GET['id'] ?? 0);
$q = mysqli_query($conn, "SELECT t.*, k.no_polisi, k.merk, k.tipe_mobil, k.tahun, p.nama_pelanggan, p.no_hp, p.alamat FROM transaksi_servis t JOIN kendaraan k ON t.id_kendaraan = k.id_kendaraan JOIN pelanggan p ON k.id_pelanggan = p.id_pelanggan WHERE t.id_transaksi = $id");
$trx = mysqli_fetch_assoc($q);
if (!$trx) die("Data transaksi tidak ditemukan.");

$details = mysqli_query($conn, "SELECT d.*, l.kode_item, l.nama_item, l.kategori FROM detail_transaksi d JOIN layanan_sparepart l ON d.id_item = l.id_item WHERE d.id_transaksi = $id");
include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center pb-2 mb-4 border-bottom no-print">
    <h3 class="fw-bold mb-0">Detail & Nota Transaksi</h3>
    <div><button onclick="window.print()" class="btn btn-primary me-2"><i class="bi bi-printer me-1"></i> Cetak Nota</button><a href="index.php" class="btn btn-outline-secondary">Kembali</a></div>
</div>
<div class="card border-0 shadow-sm p-4" style="max-width: 850px; margin: auto;">
    <div class="row border-bottom pb-3 mb-3 align-items-center">
        <div class="col-8"><h4 class="fw-bold text-primary mb-1"><i class="bi bi-car-front-fill"></i> BENGKEL MOBIL RAIHAN PRO</h4><p class="text-muted small mb-0">Jl. Raya Otomotif No. 88, Jakarta Selatan | Telp: (021) 555-0199</p></div>
        <div class="col-4 text-end"><span class="badge bg-dark fs-6 mb-1"><?= htmlspecialchars($trx['no_faktur']) ?></span><div class="small text-muted">Tanggal: <?= tanggal_indo($trx['tanggal_servis']) ?></div></div>
    </div>
    <div class="row mb-4 small">
        <div class="col-6"><h6 class="fw-bold text-uppercase text-muted">Data Pelanggan</h6><div class="fw-bold fs-6"><?= htmlspecialchars($trx['nama_pelanggan']) ?></div><div>No. HP: <?= htmlspecialchars($trx['no_hp']) ?></div><div>Alamat: <?= htmlspecialchars($trx['alamat']) ?></div></div>
        <div class="col-6 text-end"><h6 class="fw-bold text-uppercase text-muted">Data Kendaraan</h6><div class="fw-bold fs-6"><?= htmlspecialchars($trx['no_polisi']) ?></div><div><?= htmlspecialchars($trx['merk'] . ' ' . $trx['tipe_mobil']) ?> (<?= $trx['tahun'] ?>)</div><div>Mekanik: <strong><?= htmlspecialchars($trx['nama_mekanik']) ?></strong></div></div>
    </div>
    <table class="table table-bordered align-middle">
        <thead><tr><th width="50">No</th><th>Kode</th><th>Deskripsi</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr></thead>
        <tbody>
            <?php $no = 1; while ($d = mysqli_fetch_assoc($details)): ?>
            <tr><td><?= $no++ ?></td><td><?= htmlspecialchars($d['kode_item']) ?></td><td><?= htmlspecialchars($d['nama_item']) ?></td><td><?= $d['kategori'] ?></td><td class="text-end"><?= format_rupiah($d['harga_satuan']) ?></td><td class="text-center"><?= $d['qty'] ?></td><td class="text-end fw-semibold"><?= format_rupiah($d['subtotal']) ?></td></tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot><tr><th colspan="6" class="text-end">TOTAL PEMBAYARAN (<?= htmlspecialchars($trx['metode_bayar']) ?>)</th><th class="text-end fs-5 text-primary"><?= format_rupiah($trx['total_biaya']) ?></th></tr></tfoot>
    </table>
</div>
<?php include '../includes/footer.php'; ?>
