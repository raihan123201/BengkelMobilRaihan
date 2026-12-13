<?php
session_start();
require_once 'config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $query = mysqli_query($conn, "
        SELECT u.*, r.nama_role 
        FROM users u 
        JOIN roles r ON u.id_role = r.id_role 
        WHERE u.username = '$username' AND u.status_aktif = 'Aktif' LIMIT 1
    ");
    if ($row = mysqli_fetch_assoc($query)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id']      = $row['id_user'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['id_role']      = $row['id_role'];
            $_SESSION['nama_role']    = $row['nama_role'];
            header("Location: index.php");
            exit;
        }
    }
    $error = "Username atau password salah, atau akun tidak aktif!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Laporan Transaksi Servis Mobil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            max-width: 440px;
            width: 100%;
            border-radius: 16px;
            border: none;
        }
    </style>
</head>
<body>
<div class="container p-3">
    <div class="card login-card shadow-lg mx-auto">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                    <i class="bi bi-car-front-fill fs-1"></i>
                </div>
                <h4 class="fw-bold mb-1">SIM Servis Mobil</h4>
                <p class="text-muted small">Sistem Informasi Laporan Transaksi Bengkel (RBAC)</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-1"></i> <?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="admin" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" value="password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
                </button>
            </form>
            <div class="mt-4 p-2 bg-light rounded small text-muted">
                <strong>Akun Demo (3 Role):</strong><br>
                • Admin: <code>admin</code> / <code>password</code><br>
                • Kasir: <code>kasir</code> / <code>password</code><br>
                • Pemilik: <code>pemilik</code> / <code>password</code>
            </div>
        </div>
    </div>
</div>
</body>
</html>
