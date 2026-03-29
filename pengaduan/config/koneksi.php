<?php
// config/koneksi.php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_pengaduan_sekolah');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die('<div style="padding:20px;background:#fee;color:#c00;font-family:sans-serif;">
        <strong>Koneksi Database Gagal:</strong> ' . $conn->connect_error . '
        <br><small>Pastikan MySQL berjalan dan database sudah diimport.</small>
    </div>');
}

// Session helper
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
function isSiswa() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'siswa';
}
function requireLogin($role = null) {
    if (!isLoggedIn()) {
        header('Location: ../index.php');
        exit;
    }
    if ($role === 'admin' && !isAdmin()) {
        header('Location: ../index.php');
        exit;
    }
    if ($role === 'siswa' && !isSiswa()) {
        header('Location: ../index.php');
        exit;
    }
}
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
function formatTanggal($date) {
    $bulan = ['','Januari','Februari','Maret','April','Mei','Juni',
              'Juli','Agustus','September','Oktober','November','Desember'];
    $d = date('d', strtotime($date));
    $m = (int)date('m', strtotime($date));
    $y = date('Y', strtotime($date));
    return "$d {$bulan[$m]} $y";
}
function badgeStatus($status) {
    $map = [
        'Menunggu' => 'badge-warning',
        'Proses'   => 'badge-info',
        'Selesai'  => 'badge-success',
    ];
    $cls = $map[$status] ?? 'badge-secondary';
    return "<span class='badge $cls'>$status</span>";
}
