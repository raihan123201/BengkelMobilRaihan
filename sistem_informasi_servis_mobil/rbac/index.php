<?php
require_once '../config/koneksi.php';
require_once '../config/auth.php';
require_permission('rbac_manage');
$page_title = "Pengelolaan RBAC (Role & Hak Akses)";

if (isset($_POST['simpan_matrix'])) {
    $matrix = $_POST['perm'] ?? [];
    mysqli_query($conn, "DELETE FROM role_permissions");
    foreach ($matrix as $id_role => $perms) {
        $id_role = (int)$id_role;
        foreach ($perms as $id_perm) {
            $id_perm = (int)$id_perm;
            mysqli_query($conn, "INSERT INTO role_permissions (id_role, id_permission) VALUES ($id_role, $id_perm)");
        }
    }
    mysqli_query($conn, "INSERT IGNORE INTO role_permissions (id_role, id_permission) VALUES (1, 7)");
    header("Location: index.php?msg=" . urlencode("Matriks hak akses RBAC berhasil diperbarui!"));
    exit;
}

if (isset($_POST['simpan_user'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $id_role  = (int)$_POST['id_role'];
    $status   = mysqli_real_escape_string($conn, $_POST['status_aktif']);

    if (!empty($_POST['id_user'])) {
        $id_user = (int)$_POST['id_user'];
        $sql_pass = "";
        if (!empty($_POST['password'])) {
            $hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $sql_pass = ", password='$hash'";
        }
        mysqli_query($conn, "UPDATE users SET nama_lengkap='$nama', username='$username', id_role=$id_role, status_aktif='$status' $sql_pass WHERE id_user=$id_user");
        $msg = "Data pengguna & role berhasil diperbarui.";
    } else {
        $hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
        mysqli_query($conn, "INSERT INTO users (nama_lengkap, username, password, id_role, status_aktif) VALUES ('$nama', '$username', '$hash', $id_role, '$status')");
        $msg = "Pengguna baru berhasil ditambahkan.";
    }
    header("Location: index.php?msg=" . urlencode($msg));
    exit;
}

if (isset($_GET['hapus_user'])) {
    $id_user = (int)$_GET['hapus_user'];
    if ($id_user !== (int)$_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id_user=$id_user");
        header("Location: index.php?msg=" . urlencode("Akun pengguna dihapus."));
        exit;
    }
}

$roles_q = mysqli_query($conn, "SELECT * FROM roles ORDER BY id_role ASC");
$roles = [];
while ($r = mysqli_fetch_assoc($roles_q)) $roles[] = $r;

$perms_q = mysqli_query($conn, "SELECT * FROM permissions ORDER BY id_permission ASC");
$perms = [];
while ($p = mysqli_fetch_assoc($perms_q)) $perms[] = $p;

$rp_q = mysqli_query($conn, "SELECT * FROM role_permissions");
$role_perm_map = [];
while ($rp = mysqli_fetch_assoc($rp_q)) {
    $role_perm_map[$rp['id_role']][] = $rp['id_permission'];
}

$users_q = mysqli_query($conn, "SELECT u.*, r.nama_role FROM users u JOIN roles r ON u.id_role = r.id_role ORDER BY u.id_user ASC");

include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center pb-2 mb-4 border-bottom">
    <div>
        <h3 class="fw-bold mb-0"><i class="bi bi-shield-lock text-primary me-2"></i>Pengelolaan RBAC (Role-Based Access Control)</h3>
        <small class="text-muted">Atur hak akses setiap role dan manajemen akun pengguna sistem</small>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
        <i class="bi bi-person-plus me-1"></i> Tambah User
    </button>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($_GET['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0">1. Matriks Kontrol Akses Modul Berdasarkan Role</h6>
    </div>
    <form method="POST">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Modul / Fitur Aplikasi</th>
                            <th>Keterangan Hak Akses</th>
                            <?php foreach ($roles as $r): ?>
                                <th class="text-center text-uppercase" width="130">
                                    <span class="badge bg-dark"><?= htmlspecialchars($r['nama_role']) ?></span>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($perms as $p): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($p['nama_modul']) ?> <br><code class="small"><?= $p['kode_permission'] ?></code></td>
                            <td class="small text-muted"><?= htmlspecialchars($p['keterangan']) ?></td>
                            <?php foreach ($roles as $r): 
                                $checked = in_array($p['id_permission'], $role_perm_map[$r['id_role']] ?? []) ? 'checked' : '';
                            ?>
                                <td class="text-center">
                                    <input class="form-check-input" type="checkbox" name="perm[<?= $r['id_role'] ?>][]" value="<?= $p['id_permission'] ?>" <?= $checked ?> style="width:1.25em;height:1.25em;">
                                </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white text-end">
            <button type="submit" name="simpan_matrix" class="btn btn-success">
                <i class="bi bi-check2-circle me-1"></i> Simpan Konfigurasi RBAC
            </button>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0">2. Daftar Pengguna & Penugasan Role</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role Akses</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($u = mysqli_fetch_assoc($users_q)): ?>
                    <tr>
                        <td class="ps-3 fw-semibold"><?= htmlspecialchars($u['nama_lengkap']) ?></td>
                        <td><code><?= htmlspecialchars($u['username']) ?></code></td>
                        <td><span class="badge bg-primary text-uppercase"><?= htmlspecialchars($u['nama_role']) ?></span></td>
                        <td>
                            <span class="badge <?= $u['status_aktif'] == 'Aktif' ? 'bg-success' : 'bg-secondary' ?>">
                                <?= $u['status_aktif'] ?>
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditUser<?= $u['id_user'] ?>">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <?php if ($u['id_user'] != $_SESSION['user_id']): ?>
                            <a href="?hapus_user=<?= $u['id_user'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus user ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEditUser<?= $u['id_user'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Pengguna & Role</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_user" value="<?= $u['id_user'] ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($u['nama_lengkap']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($u['username']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password Baru <small class="text-muted">(Kosongkan jika tidak diubah)</small></label>
                                        <input type="password" name="password" class="form-control">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Role</label>
                                            <select name="id_role" class="form-select">
                                                <?php foreach ($roles as $r): ?>
                                                    <option value="<?= $r['id_role'] ?>" <?= $r['id_role'] == $u['id_role'] ? 'selected' : '' ?>>
                                                        <?= strtoupper($r['nama_role']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Status Akun</label>
                                            <select name="status_aktif" class="form-select">
                                                <option value="Aktif" <?= $u['status_aktif'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                                <option value="Nonaktif" <?= $u['status_aktif'] == 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" name="simpan_user" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahUser" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilih Role</label>
                        <select name="id_role" class="form-select">
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= $r['id_role'] ?>"><?= strtoupper($r['nama_role']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status_aktif" class="form-select">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan_user" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
