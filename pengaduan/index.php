<?php
// index.php — redirect ke halaman publik siswa
header('Location: pengaduan_publik.php');
exit;

session_start();
require_once 'config/koneksi.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    if (isAdmin()) header('Location: pages/admin/dashboard.php');
    else header('Location: pages/siswa/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';
    
    if ($role === 'admin') {
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['user_id']   = $admin['id_admin'];
            $_SESSION['username']  = $admin['username'];
            $_SESSION['nama']      = $admin['nama_lengkap'];
            $_SESSION['role']      = 'admin';
            header('Location: pages/admin/dashboard.php');
            exit;
        } else {
            $error = 'Username atau password admin salah!';
        }
    } elseif ($role === 'siswa') {
        $nis      = (int)($_POST['nis'] ?? 0);
        $password = $_POST['password_siswa'] ?? '';
        
        $stmt = $conn->prepare("SELECT * FROM siswa WHERE nis = ?");
        $stmt->bind_param('i', $nis);
        $stmt->execute();
        $result = $stmt->get_result();
        $siswa = $result->fetch_assoc();
        
        if ($siswa && password_verify($password, $siswa['password'])) {
            $_SESSION['user_id'] = $siswa['nis'];
            $_SESSION['nis']     = $siswa['nis'];
            $_SESSION['nama']    = $siswa['nama_siswa'];
            $_SESSION['kelas']   = $siswa['kelas'];
            $_SESSION['role']    = 'siswa';
            header('Location: pages/siswa/dashboard.php');
            exit;
        } else {
            $error = 'NIS atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Pengaduan Sarana Sekolah</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">
        <div class="login-logo">
            <div class="icon-wrap">🏫</div>
            <h1>Aspirasi Sekolah</h1>
            <p>Aplikasi Pengaduan Sarana &amp; Prasarana</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fa fa-circle-exclamation"></i> <?= $error ?></div>
        <?php endif; ?>

        <div class="tab-switcher">
            <button class="tab-btn active" onclick="switchTab('admin',this)">👔 Admin</button>
            <button class="tab-btn" onclick="switchTab('siswa',this)">🎒 Siswa</button>
        </div>

        <!-- Form Admin -->
        <form class="login-form active" id="form-admin" method="POST">
            <input type="hidden" name="role" value="admin">
            <div class="form-group">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <i class="fa fa-user input-icon"></i>
                    <input type="text" name="username" class="form-control" placeholder="Username admin" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <i class="fa fa-lock input-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn-login">Masuk sebagai Admin</button>
        </form>

        <!-- Form Siswa -->
        <form class="login-form" id="form-siswa" method="POST">
            <input type="hidden" name="role" value="siswa">
            <div class="form-group">
                <label class="form-label">NIS (Nomor Induk Siswa)</label>
                <div class="input-group">
                    <i class="fa fa-id-card input-icon"></i>
                    <input type="number" name="nis" class="form-control" placeholder="Masukkan NIS" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <i class="fa fa-lock input-icon"></i>
                    <input type="password" name="password_siswa" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn-login">Masuk sebagai Siswa</button>
        </form>

        <p style="text-align:center;font-size:11px;color:var(--gray-400);margin-top:20px;">
            Demo: Admin (admin/admin123) · Siswa NIS (1234567890/siswa123)
        </p>
    </div>
</div>
<script>
function switchTab(tab, el) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.login-form').forEach(f => f.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('form-' + tab).classList.add('active');
}
</script>
</body>
</html>
