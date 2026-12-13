<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';
require_permission('kendaraan_crud');
$page_title = "Data Kendaraan";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pelanggan = (int)$_POST['id_pelanggan'];
    $no_polisi    = strtoupper(mysqli_real_escape_string($conn, trim($_POST['no_polisi'])));
    $merk         = mysqli_real_escape_string($conn, $_POST['merk']);
    $tipe_mobil   = mysqli_real_escape_string($conn, $_POST['tipe_mobil']);
    $tahun        = (int)$_POST['tahun'];

    if (!empty($_POST['id_kendaraan'])) {
        $id = (int)$_POST['id_kendaraan'];
        mysqli_query($conn, "UPDATE kendaraan SET id_pelanggan=$id_pelanggan, no_polisi='$no_polisi', merk='$merk', tipe_mobil='$tipe_mobil', tahun=$tahun WHERE id_kendaraan=$id");
        $msg = "Data kendaraan diperbarui.";
    } else {
        mysqli_query($conn, "INSERT INTO kendaraan (id_pelanggan, no_polisi, merk, tipe_mobil, tahun) VALUES ($id_pelanggan, '$no_polisi', '$merk', '$tipe_mobil', $tahun)");
        $msg = "Kendaraan berhasil ditambahkan.";
    }
    header("Location: index.php?msg=" . urlencode($msg));
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM kendaraan WHERE id_kendaraan=$id");
    header("Location: index.php?msg=" . urlencode("Data kendaraan dihapus."));
    exit;
}

$kendaraan = mysqli_query($conn, "SELECT k.*, p.nama_pelanggan FROM kendaraan k JOIN pelanggan p ON k.id_pelanggan = p.id_pelanggan ORDER BY k.id_kendaraan DESC");
$pelanggan_list = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");
$pelanggan_arr = [];
while ($p = mysqli_fetch_assoc($pelanggan_list)) $pelanggan_arr[] = $p;

include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center pb-2 mb-4 border-bottom">
    <h3 class="fw-bold mb-0">Data Kendaraan Pelanggan (CRUD 2)</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg me-1"></i> Tambah Kendaraan</button>
</div>
<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($_GET['msg']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th class="ps-3">No. Polisi</th><th>Merk & Tipe</th><th>Tahun</th><th>Pemilik</th><th class="text-end pe-3">Aksi</th></tr></thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($kendaraan)): ?>
                    <tr>
                        <td class="ps-3"><span class="badge bg-dark fs-6"><?= htmlspecialchars($row['no_polisi']) ?></span></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['merk'] . ' ' . $row['tipe_mobil']) ?></td>
                        <td><?= $row['tahun'] ?></td>
                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                        <td class="text-end pe-3">
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_kendaraan'] ?>"><i class="bi bi-pencil"></i></button>
                            <a href="?hapus=<?= $row['id_kendaraan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kendaraan ini?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <div class="modal fade" id="modalEdit<?= $row['id_kendaraan'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Edit Kendaraan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_kendaraan" value="<?= $row['id_kendaraan'] ?>">
                                    <div class="mb-3"><label class="form-label">Pemilik</label><select name="id_pelanggan" class="form-select"><?php foreach ($pelanggan_arr as $p): ?><option value="<?= $p['id_pelanggan'] ?>" <?= $p['id_pelanggan'] == $row['id_pelanggan'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nama_pelanggan']) ?></option><?php endforeach; ?></select></div>
                                    <div class="mb-3"><label class="form-label">Nomor Polisi</label><input type="text" name="no_polisi" class="form-control" value="<?= htmlspecialchars($row['no_polisi']) ?>" required></div>
                                    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Merk</label><input type="text" name="merk" class="form-control" value="<?= htmlspecialchars($row['merk']) ?>" required></div><div class="col-md-6 mb-3"><label class="form-label">Tipe</label><input type="text" name="tipe_mobil" class="form-control" value="<?= htmlspecialchars($row['tipe_mobil']) ?>" required></div></div>
                                    <div class="mb-3"><label class="form-label">Tahun</label><input type="number" name="tahun" class="form-control" value="<?= $row['tahun'] ?>" required></div>
                                </div>
                                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
                            </form>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Tambah Kendaraan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Pemilik</label><select name="id_pelanggan" class="form-select" required><option value="">-- Pilih Pelanggan --</option><?php foreach ($pelanggan_arr as $p): ?><option value="<?= $p['id_pelanggan'] ?>"><?= htmlspecialchars($p['nama_pelanggan']) ?></option><?php endforeach; ?></select></div>
                <div class="mb-3"><label class="form-label">Nomor Polisi</label><input type="text" name="no_polisi" class="form-control" required></div>
                <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Merk</label><input type="text" name="merk" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">Tipe</label><input type="text" name="tipe_mobil" class="form-control" required></div></div>
                <div class="mb-3"><label class="form-label">Tahun</label><input type="number" name="tahun" class="form-control" value="2022" required></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
