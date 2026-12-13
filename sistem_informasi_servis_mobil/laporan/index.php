<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';
require_permission('laporan_view');
$page_title = "Laporan Transaksi Servis";

$tgl_awal  = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');
$status    = $_GET['status'] ?? '';

$where = "WHERE t.tanggal_servis BETWEEN '" . mysqli_real_escape_string($conn, $tgl_awal) . "' AND '" . mysqli_real_escape_string($conn, $tgl_akhir) . "'";
if ($status !== '') $where .= " AND t.status_servis = '" . mysqli_real_escape_string($conn, $status) . "'";

$result = mysqli_query($conn, "SELECT t.*, k.no_polisi, k.merk, k.tipe_mobil, p.nama_pelanggan FROM transaksi_servis t JOIN kendaraan k ON t.id_kendaraan = k.id_kendaraan JOIN pelanggan p ON k.id_pelanggan = p.id_pelanggan $where ORDER BY t.tanggal_servis ASC");
$rows = [];
$grand_total = 0;
while ($r = mysqli_fetch_assoc($result)) { $rows[] = $r; $grand_total += (float)$r['total_biaya']; }

if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=Laporan_Transaksi_Servis_' . $tgl_awal . '_sd_' . $tgl_akhir . '.csv');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['No', 'No Faktur', 'Tanggal', 'Pelanggan', 'No Polisi', 'Kendaraan', 'Mekanik', 'Metode Bayar', 'Status', 'Total Biaya']);
    $no = 1;
    foreach ($rows as $r) fputcsv($output, [$no++, $r['no_faktur'], $r['tanggal_servis'], $r['nama_pelanggan'], $r['no_polisi'], $r['merk'].' '.$r['tipe_mobil'], $r['nama_mekanik'], $r['metode_bayar'], $r['status_servis'], $r['total_biaya']]);
    fputcsv($output, ['', '', '', '', '', '', '', '', 'TOTAL PENDAPATAN', $grand_total]);
    fclose($output);
    exit;
}

include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center pb-2 mb-4 border-bottom no-print">
    <h3 class="fw-bold mb-0">Laporan Transaksi Servis Mobil</h3>
    <div>
        <a href="?tgl_awal=<?= urlencode($tgl_awal) ?>&tgl_akhir=<?= urlencode($tgl_akhir) ?>&status=<?= urlencode($status) ?>&export=csv" class="btn btn-success me-2"><i class="bi bi-file-earmark-excel me-1"></i> Export Excel (CSV)</a>
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i> Cetak Laporan</button>
    </div>
</div>
<div class="card border-0 shadow-sm mb-4 no-print">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3"><label class="form-label small fw-bold">Dari Tanggal</label><input type="date" name="tgl_awal" class="form-control" value="<?= htmlspecialchars($tgl_awal) ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-bold">Sampai Tanggal</label><input type="date" name="tgl_akhir" class="form-control" value="<?= htmlspecialchars($tgl_akhir) ?>"></div>
            <div class="col-md-3"><label class="form-label small fw-bold">Status</label><select name="status" class="form-select"><option value="">-- Semua --</option><option value="Lunas" <?= $status=='Lunas'?'selected':'' ?>>Lunas</option><option value="Selesai" <?= $status=='Selesai'?'selected':'' ?>>Selesai</option><option value="Proses" <?= $status=='Proses'?'selected':'' ?>>Proses</option></select></div>
            <div class="col-md-3"><button type="submit" class="btn btn-dark w-100">Tampilkan Laporan</button></div>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm p-4">
    <div class="text-center border-bottom pb-3 mb-4"><h4 class="fw-bold mb-1">LAPORAN TRANSAKSI SERVIS MOBIL</h4><h6 class="text-primary fw-bold mb-1">BENGKEL MOBIL RAIHAN PRO</h6><p class="text-muted small mb-0">Periode: <strong><?= tanggal_indo($tgl_awal) ?></strong> s/d <strong><?= tanggal_indo($tgl_akhir) ?></strong></p></div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead><tr><th class="text-center" width="45">No</th><th>No. Faktur</th><th>Tanggal</th><th>Pelanggan</th><th>Kendaraan</th><th>Mekanik</th><th>Metode</th><th>Status</th><th class="text-end">Total Biaya</th></tr></thead>
            <tbody>
                <?php $no = 1; foreach ($rows as $r): ?>
                <tr><td class="text-center"><?= $no++ ?></td><td><?= htmlspecialchars($r['no_faktur']) ?></td><td><?= date('d/m/Y', strtotime($r['tanggal_servis'])) ?></td><td><?= htmlspecialchars($r['nama_pelanggan']) ?></td><td><?= htmlspecialchars($r['no_polisi'].' - '.$r['merk'].' '.$r['tipe_mobil']) ?></td><td><?= htmlspecialchars($r['nama_mekanik']) ?></td><td><?= htmlspecialchars($r['metode_bayar']) ?></td><td><?= htmlspecialchars($r['status_servis']) ?></td><td class="text-end fw-semibold"><?= format_rupiah($r['total_biaya']) ?></td></tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot><tr class="table-light"><th colspan="8" class="text-end">TOTAL PENDAPATAN:</th><th class="text-end fs-5 text-success"><?= format_rupiah($grand_total) ?></th></tr></tfoot>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
