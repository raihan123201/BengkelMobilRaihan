<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';
require_permission('layanan_crud');
$page_title = "Jasa & Sparepart";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode     = strtoupper(mysqli_real_escape_string($conn, trim($_POST['kode_item'])));
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_item']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga    = (float)$_POST['harga'];
    $stok     = (int)$_POST['stok'];

    if (!empty($_POST['id_item'])) {
        $id = (int)$_POST['id_item'];
        mysqli_query($conn, "UPDATE layanan_sparepart SET kode_item='$kode', nama_item='$nama', kategori='$kategori', harga=$harga, stok=$stok WHERE id_item=$id");
        $msg = "Item jasa/sparepart diperbarui.";
    } else {
        mysqli_query($conn, "INSERT INTO layanan_sparepart (kode_item, nama_item, kategori, harga, stok) VALUES ('$kode', '$nama', '$kategori', $harga, $stok)");
        $msg = "Item baru berhasil ditambahkan.";
    }
    header("Location: index.php?msg=" . urlencode($msg));
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM layanan_sparepart WHERE id_item=$id");
    header("Location: index.php?msg=" . urlencode("Item berhasil dihapus."));
    exit;
}

$items = mysqli_query($conn, "SELECT * FROM layanan_sparepart ORDER BY kategori ASC, nama_item ASC");
include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center pb-2 mb-4 border-bottom">
    <h3 class="fw-bold mb-0">Master Jasa Servis & Sparepart (CRUD 3)</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg me-1"></i> Tambah Item</button>
</div>
<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($_GET['msg']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th class="ps-3">Kode</th><th>Nama Item</th><th>Kategori</th><th>Harga</th><th>Stok</th><th class="text-end pe-3">Aksi</th></tr></thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($items)): ?>
                    <tr>
                        <td class="ps-3 fw-bold text-secondary"><?= htmlspecialchars($row['kode_item']) ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['nama_item']) ?></td>
                        <td><span class="badge <?= $row['kategori'] == 'Jasa Servis' ? 'bg-primary' : 'bg-info text-dark' ?>"><?= $row['kategori'] ?></span></td>
                        <td class="fw-bold"><?= format_rupiah($row['harga']) ?></td>
                        <td><?= $row['kategori'] == 'Jasa Servis' ? '-' : $row['stok'] . ' pcs' ?></td>
                        <td class="text-end pe-3">
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_item'] ?>"><i class="bi bi-pencil"></i></button>
                            <a href="?hapus=<?= $row['id_item'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus item ini?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <div class="modal fade" id="modalEdit<?= $row['id_item'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Edit Item</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_item" value="<?= $row['id_item'] ?>">
                                    <div class="mb-3"><label class="form-label">Kode</label><input type="text" name="kode_item" class="form-control" value="<?= htmlspecialchars($row['kode_item']) ?>" required></div>
                                    <div class="mb-3"><label class="form-label">Nama Item</label><input type="text" name="nama_item" class="form-control" value="<?= htmlspecialchars($row['nama_item']) ?>" required></div>
                                    <div class="mb-3"><label class="form-label">Kategori</label><select name="kategori" class="form-select"><option value="Jasa Servis" <?= $row['kategori']=='Jasa Servis'?'selected':'' ?>>Jasa Servis</option><option value="Sparepart" <?= $row['kategori']=='Sparepart'?'selected':'' ?>>Sparepart</option></select></div>
                                    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Harga</label><input type="number" name="harga" class="form-control" value="<?= $row['harga'] ?>" required></div><div class="col-md-6 mb-3"><label class="form-label">Stok</label><input type="number" name="stok" class="form-control" value="<?= $row['stok'] ?>" required></div></div>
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
            <div class="modal-header"><h5 class="modal-title">Tambah Item</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Kode</label><input type="text" name="kode_item" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Nama Item</label><input type="text" name="nama_item" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Kategori</label><select name="kategori" class="form-select"><option value="Jasa Servis">Jasa Servis</option><option value="Sparepart">Sparepart</option></select></div>
                <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Harga</label><input type="number" name="harga" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">Stok</label><input type="number" name="stok" class="form-control" value="10" required></div></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
