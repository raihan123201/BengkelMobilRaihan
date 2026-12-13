<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';
require_permission('transaksi_crud');
$page_title = "Data Transaksi Servis";

if (isset($_POST['update_status'])) {
    $id = (int)$_POST['id_transaksi'];
    $status = mysqli_real_escape_string($conn, $_POST['status_servis']);
    $metode = mysqli_real_escape_string($conn, $_POST['metode_bayar']);
    mysqli_query($conn, "UPDATE transaksi_servis SET status_servis='$status', metode_bayar='$metode' WHERE id_transaksi=$id");
    header("Location: index.php?msg=" . urlencode("Status transaksi berhasil diperbarui."));
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM transaksi_servis WHERE id_transaksi=$id");
    header("Location: index.php?msg=" . urlencode("Transaksi berhasil dihapus."));
    exit;
}

$transaksi = mysqli_query($conn, "
    SELECT t.*, k.no_polisi, k.merk, k.tipe_mobil, p.nama_pelanggan 
    FROM transaksi_servis t
    JOIN kendaraan k ON t.id_kendaraan = k.id_kendaraan
    JOIN pelanggan p ON k.id_pelanggan = p.id_pelanggan
    ORDER BY t.tanggal_servis DESC, t.id_transaksi DESC
");

include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center pb-2 mb-4 border-bottom">
    <h3 class="fw-bold mb-0">Daftar Transaksi Servis (CRUD 4)</h3>
    <a href="tambah.php" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Input Transaksi Baru</a>
</div>
<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($_GET['msg']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th class="ps-3">No. Faktur</th><th>Tanggal</th><th>Kendaraan & Pemilik</th><th>Mekanik</th><th>Metode</th><th>Total</th><th>Status</th><th class="text-end pe-3">Aksi</th></tr></thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($transaksi)): ?>
                    <tr>
                        <td class="ps-3 fw-bold text-primary"><?= htmlspecialchars($row['no_faktur']) ?></td>
                        <td><?= tanggal_indo($row['tanggal_servis']) ?></td>
                        <td><span class="badge bg-dark"><?= htmlspecialchars($row['no_polisi']) ?></span> <span class="fw-semibold"><?= htmlspecialchars($row['merk'] . ' ' . $row['tipe_mobil']) ?></span><small class="text-muted d-block">Pemilik: <?= htmlspecialchars($row['nama_pelanggan']) ?></small></td>
                        <td><?= htmlspecialchars($row['nama_mekanik']) ?></td>
                        <td><?= htmlspecialchars($row['metode_bayar']) ?></td>
                        <td class="fw-bold"><?= format_rupiah($row['total_biaya']) ?></td>
                        <td><?php $badge = $row['status_servis'] == 'Lunas' ? 'bg-success' : ($row['status_servis'] == 'Selesai' ? 'bg-info' : 'bg-warning text-dark'); ?><span class="badge <?= $badge ?>"><?= $row['status_servis'] ?></span></td>
                        <td class="text-end pe-3">
                            <a href="detail.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-info text-white" title="Cetak Nota"><i class="bi bi-printer"></i></a>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalStatus<?= $row['id_transaksi'] ?>" title="Update Status"><i class="bi bi-pencil"></i></button>
                            <a href="?hapus=<?= $row['id_transaksi'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus transaksi ini?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <div class="modal fade" id="modalStatus<?= $row['id_transaksi'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Update Status Pembayaran</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_transaksi" value="<?= $row['id_transaksi'] ?>">
                                    <div class="mb-3"><label class="form-label">Metode Bayar</label><select name="metode_bayar" class="form-select"><option value="Tunai" <?= $row['metode_bayar']=='Tunai'?'selected':'' ?>>Tunai</option><option value="Transfer Bank" <?= $row['metode_bayar']=='Transfer Bank'?'selected':'' ?>>Transfer Bank</option><option value="QRIS" <?= $row['metode_bayar']=='QRIS'?'selected':'' ?>>QRIS</option><option value="Kartu Debit" <?= $row['metode_bayar']=='Kartu Debit'?'selected':'' ?>>Kartu Debit</option></select></div>
                                    <div class="mb-3"><label class="form-label">Status Servis</label><select name="status_servis" class="form-select"><option value="Lunas" <?= $row['status_servis']=='Lunas'?'selected':'' ?>>Lunas</option><option value="Selesai" <?= $row['status_servis']=='Selesai'?'selected':'' ?>>Selesai</option><option value="Proses" <?= $row['status_servis']=='Proses'?'selected':'' ?>>Proses</option></select></div>
                                </div>
                                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" name="update_status" class="btn btn-primary">Simpan</button></div>
                            </form>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
