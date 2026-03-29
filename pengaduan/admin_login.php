<?php
session_start();
require_once 'config/koneksi.php';

if (isAdmin()) { header('Location: pages/admin/dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['user_id']  = $admin['id_admin'];
        $_SESSION['username'] = $admin['username'];
        $_SESSION['nama']     = $admin['nama_lengkap'];
        $_SESSION['role']     = 'admin';
        header('Location: pages/admin/dashboard.php');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin — Aspirasi Sekolah</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">
        <div class="login-logo">
            <div class="icon-wrap">🔐</div>
            <h1>Login Admin</h1>
            <p>Aplikasi Pengaduan Sarana Sekolah</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fa fa-circle-exclamation"></i> <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <i class="fa fa-user input-icon"></i>
                    <input type="text" name="username" class="form-control" placeholder="Username admin" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <i class="fa fa-lock input-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn-login">
                <i class="fa fa-right-to-bracket"></i> Masuk sebagai Admin
            </button>
        </form>

        <div style="text-align:center;margin-top:20px">
            <a href="pengaduan_publik.php" style="font-size:13px;color:var(--gray-500)">
                ← Kembali ke Halaman Pengaduan
            </a>
        </div>
    </div>
</div>
</body>
</html>
