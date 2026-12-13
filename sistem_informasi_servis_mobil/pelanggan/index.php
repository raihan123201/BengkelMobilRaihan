<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';
require_permission('pelanggan_crud');
$page_title = "Data Pelanggan";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    if (!empty($_POST['id_pelanggan'])) {
        $id = (int)$_POST['id_pelanggan'];
        mysqli_query($conn, "UPDATE pelanggan SET nama_pelanggan='$nama', no_hp='$no_hp', alamat='$alamat' WHERE id_pelanggan=$id");
        $msg = "Data pelanggan berhasil diperbarui.";
    } else {
        mysqli_query($conn, "INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat) VALUES ('$nama', '$no_hp', '$alamat')");
        $msg = "Pelanggan baru berhasil ditambahkan.";
    }
    header("Location: index.php?msg=" . urlencode($msg));
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan=$id");
    header("Location: index.php?msg=" . urlencode("Data pelanggan dihapus."));
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center pb-2 mb-4 border-bottom">
    <h3 class="fw-bold mb-0">Data Pelanggan (CRUD 1)</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pelanggan
    </button>
</div>
<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($_GET['msg']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th class="ps-3" width="60">No</th><th>Nama Pelanggan</th><th>No. HP</th><th>Alamat</th><th class="text-end pe-3" width="160">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td class="ps-3"><?= $no++ ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                        <td><?= htmlspecialchars($row['no_hp']) ?></td>
                        <td><?= htmlspecialchars($row['alamat']) ?></td>
                        <td class="text-end pe-3">
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_pelanggan'] ?>"><i class="bi bi-pencil"></i></button>
                            <a href="?hapus=<?= $row['id_pelanggan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pelanggan ini?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <div class="modal fade" id="modalEdit<?= $row['id_pelanggan'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Edit Pelanggan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_pelanggan" value="<?= $row['id_pelanggan'] ?>">
                                    <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama_pelanggan" class="form-control" value="<?= htmlspecialchars($row['nama_pelanggan']) ?>" required></div>
                                    <div class="mb-3"><label class="form-label">No. HP</label><input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($row['no_hp']) ?>" required></div>
                                    <div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($row['alamat']) ?></textarea></div>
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
            <div class="modal-header"><h5 class="modal-title">Tambah Pelanggan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama_pelanggan" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">No. HP</label><input type="text" name="no_hp" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
