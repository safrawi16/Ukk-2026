<?php
// pages/layout/header.php
// Expects: $pageTitle, $activeMenu, $role
$role = $_SESSION['role'] ?? 'siswa';
$nama = $_SESSION['nama'] ?? 'User';
$initial = strtoupper(substr($nama, 0, 1));
$baseUrl = ($role === 'admin') ? '../../' : '../../';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Dashboard' ?> — Aspirasi Sekolah</title>
<link rel="stylesheet" href="<?= $baseUrl ?>assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="wrapper">

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="logo-wrap">
            <div class="logo-icon">🏫</div>
            <div class="logo-text">
                <div class="title">Aspirasi Sekolah</div>
                <div class="sub"><?= $role === 'admin' ? 'Panel Admin' : 'Portal Siswa' ?></div>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <?php if ($role === 'admin'): ?>
        <div class="nav-label">Menu Utama</div>
        <div class="nav-item">
            <a href="<?= $baseUrl ?>pages/admin/dashboard.php" class="nav-link <?= ($activeMenu==='dashboard')?'active':'' ?>">
                <span class="icon"><i class="fa fa-gauge"></i></span> Dashboard
            </a>
        </div>
        <div class="nav-item">
            <a href="<?= $baseUrl ?>pages/admin/aspirasi.php" class="nav-link <?= ($activeMenu==='aspirasi')?'active':'' ?>">
                <span class="icon"><i class="fa fa-inbox"></i></span> Semua Aspirasi
            </a>
        </div>
        <div class="nav-label">Manajemen</div>
        <div class="nav-item">
            <a href="<?= $baseUrl ?>pages/admin/kategori.php" class="nav-link <?= ($activeMenu==='kategori')?'active':'' ?>">
                <span class="icon"><i class="fa fa-tags"></i></span> Kategori
            </a>
        </div>
        <div class="nav-item">
            <a href="<?= $baseUrl ?>pages/admin/siswa.php" class="nav-link <?= ($activeMenu==='siswa')?'active':'' ?>">
                <span class="icon"><i class="fa fa-users"></i></span> Data Siswa
            </a>
        </div>
        <?php else: ?>
        <div class="nav-label">Menu Utama</div>
        <div class="nav-item">
            <a href="<?= $baseUrl ?>pages/siswa/dashboard.php" class="nav-link <?= ($activeMenu==='dashboard')?'active':'' ?>">
                <span class="icon"><i class="fa fa-house"></i></span> Beranda
            </a>
        </div>
        <div class="nav-item">
            <a href="<?= $baseUrl ?>pages/siswa/form_aspirasi.php" class="nav-link <?= ($activeMenu==='form')?'active':'' ?>">
                <span class="icon"><i class="fa fa-plus-circle"></i></span> Buat Aspirasi
            </a>
        </div>
        <div class="nav-item">
            <a href="<?= $baseUrl ?>pages/siswa/histori.php" class="nav-link <?= ($activeMenu==='histori')?'active':'' ?>">
                <span class="icon"><i class="fa fa-clock-rotate-left"></i></span> Riwayat Aspirasi
            </a>
        </div>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar"><?= $initial ?></div>
            <div class="user-info">
                <div class="name"><?= htmlspecialchars($nama) ?></div>
                <div class="role"><?= $role === 'admin' ? 'Administrator' : ($_SESSION['kelas'] ?? 'Siswa') ?></div>
            </div>
            <a href="<?= $baseUrl ?>logout.php" class="btn-logout" title="Logout">
                <i class="fa fa-right-from-bracket"></i>
            </a>
        </div>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="topbar">
        <div class="topbar-title">
            <h1><?= $pageTitle ?? 'Dashboard' ?></h1>
            <p><?= date('l, d F Y') ?></p>
        </div>
        <div style="display:flex;align-items:center;gap:10px;">
            <button onclick="toggleSidebar()" style="display:none;background:none;border:none;font-size:20px;cursor:pointer;" id="menuBtn">
                <i class="fa fa-bars"></i>
            </button>
        </div>
    </div>
    <div class="page-content">
