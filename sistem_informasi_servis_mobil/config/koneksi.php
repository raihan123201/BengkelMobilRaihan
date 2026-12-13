<?php
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$db   = getenv('DB_NAME') ?: 'db_servis_mobil_phpmyadmin';
$port = getenv('DB_PORT') ?: 3306;

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @mysqli_connect($host, $user, $pass, $db, (int)$port);

if (!$conn) {
    die("<div style='font-family:sans-serif;padding:20px;background:#fee2e2;color:#991b1b;border-radius:8px;margin:20px;'>
        <h3>Koneksi Database Gagal!</h3>
        <p>Pastikan database <b>$db</b> sudah dibuat dan pengaturan di <code>config/koneksi.php</code> sudah sesuai.</p>
        <small>Error: " . htmlspecialchars(mysqli_connect_error()) . "</small>
    </div>");
}

mysqli_set_charset($conn, "utf8mb4");

if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? "https://" : "http://";
    $hostName = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $rootPath = preg_replace('#/(pelanggan|kendaraan|layanan|transaksi|laporan|rbac)$#', '', rtrim($scriptDir, '/'));
    define('BASE_URL', $protocol . $hostName . $rootPath);
}

function format_rupiah($angka) {
    return "Rp " . number_format((float)$angka, 0, ',', '.');
}

function tanggal_indo($tanggal) {
    if (!$tanggal) return '-';
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $pecahkan = explode('-', date('Y-m-d', strtotime($tanggal)));
    return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}
?>
