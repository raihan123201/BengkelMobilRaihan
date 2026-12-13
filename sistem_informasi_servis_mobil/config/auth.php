<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "/login.php");
    exit;
}

function get_user_permissions($conn, $id_role) {
    $perms = [];
    $id_role = (int)$id_role;
    $q = mysqli_query($conn, "
        SELECT p.kode_permission 
        FROM role_permissions rp 
        JOIN permissions p ON rp.id_permission = p.id_permission 
        WHERE rp.id_role = $id_role
    ");
    while ($row = mysqli_fetch_assoc($q)) {
        $perms[] = $row['kode_permission'];
    }
    return $perms;
}

$USER_PERMISSIONS = get_user_permissions($conn, $_SESSION['id_role'] ?? 0);

function has_permission($kode) {
    global $USER_PERMISSIONS;
    return in_array($kode, $USER_PERMISSIONS);
}

function require_permission($kode) {
    if (!has_permission($kode)) {
        http_response_code(403);
        die("<div style='font-family:sans-serif;max-width:500px;margin:80px auto;padding:30px;border:1px solid #fecaca;background:#fef2f2;color:#991b1b;border-radius:12px;text-align:center;'>
            <h2>403 - Akses Ditolak (RBAC)</h2>
            <p>Role Anda (<b>" . htmlspecialchars($_SESSION['nama_role'] ?? '-') . "</b>) tidak memiliki izin <code>$kode</code> untuk mengakses halaman ini.</p>
            <a href='" . BASE_URL . "/index.php' style='display:inline-block;margin-top:10px;padding:8px 16px;background:#1e293b;color:#fff;text-decoration:none;border-radius:6px;'>Kembali ke Dashboard</a>
        </div>");
    }
}
?>
