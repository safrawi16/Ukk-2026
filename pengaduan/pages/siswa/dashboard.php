<?php
session_start();
require_once '../../config/koneksi.php';
requireLogin('siswa');

$nis = $_SESSION['nis'];

// Stats siswa
$total   = $conn->query("SELECT COUNT(*) c FROM input_aspirasi WHERE nis=$nis")->fetch_assoc()['c'];
$menu    = $conn->query("SELECT COUNT(*) c FROM aspirasi a JOIN input_aspirasi ia ON a.id_pelaporan=ia.id_pelaporan WHERE ia.nis=$nis AND a.status='Menunggu'")->fetch_assoc()['c'];
$proses  = $conn->query("SELECT COUNT(*) c FROM aspirasi a JOIN input_aspirasi ia ON a.id_pelaporan=ia.id_pelaporan WHERE ia.nis=$nis AND a.status='Proses'")->fetch_assoc()['c'];
$selesai = $conn->query("SELECT COUNT(*) c FROM aspirasi a JOIN input_aspirasi ia ON a.id_pelaporan=ia.id_pelaporan WHERE ia.nis=$nis AND a.status='Selesai'")->fetch_assoc()['c'];

// Riwayat terbaru
$recent = $conn->query("
    SELECT ia.*, k.ket_kategori, COALESCE(a.status,'Menunggu') as status, a.feedback
    FROM input_aspirasi ia
    LEFT JOIN kategori k ON ia.id_kategori=k.id_kategori
    LEFT JOIN aspirasi a ON ia.id_pelaporan=a.id_pelaporan
    WHERE ia.nis=$nis ORDER BY ia.created_at DESC LIMIT 5
");

$pageTitle  = 'Beranda Siswa';
$activeMenu = 'dashboard';
include '../layout/header.php';
?>

<!-- Welcome Banner -->
<div style="background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:var(--radius-lg);padding:24px 28px;margin-bottom:24px;color:white;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px">
    <div>
        <div style="font-size:13px;opacity:.8;margin-bottom:4px">Selamat datang,</div>
        <div style="font-size:22px;font-family:var(--font-display);font-weight:700"><?= htmlspecialchars($_SESSION['nama']) ?></div>
        <div style="font-size:13px;opacity:.7;margin-top:2px">Kelas <?= htmlspecialchars($_SESSION['kelas']) ?> · NIS <?= $nis ?></div>
    </div>
    <a href="form_aspirasi.php" class="btn" style="background:white;color:var(--primary);font-weight:700">
        <i class="fa fa-plus"></i> Buat Aspirasi Baru
    </a>
</div>

<!-- Stats -->
<div class="stats-grid" style="margin-bottom:24px">
    <div class="stat-card">
        <div class="stat-icon blue">📋</div>
        <div><div class="stat-number"><?= $total ?></div><div class="stat-label">Total Aspirasi</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow">⏳</div>
        <div><div class="stat-number"><?= $menu ?></div><div class="stat-label">Menunggu</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon indigo">⚙️</div>
        <div><div class="stat-number"><?= $proses ?></div><div class="stat-label">Diproses</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div><div class="stat-number"><?= $selesai ?></div><div class="stat-label">Selesai</div></div>
    </div>
</div>

<!-- Riwayat Terbaru -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Aspirasi Terbaru Saya</span>
        <a href="histori.php" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <?php if ($recent->num_rows === 0): ?>
    <div class="empty-state">
        <div class="icon">📝</div>
        <h3>Belum ada aspirasi</h3>
        <p style="font-size:13px;margin-top:6px">Klik tombol "Buat Aspirasi Baru" untuk menyampaikan keluhan</p>
    </div>
    <?php else: ?>
    <div class="table-responsive">
        <table>
            <thead><tr><th>Tanggal</th><th>Kategori</th><th>Lokasi</th><th>Status</th><th>Feedback</th></tr></thead>
            <tbody>
            <?php while($row=$recent->fetch_assoc()): ?>
            <tr>
                <td style="font-size:12px;white-space:nowrap"><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
                <td><?= htmlspecialchars($row['lokasi']) ?></td>
                <td><?= badgeStatus($row['status']) ?></td>
                <td style="max-width:220px;font-size:12px;color:var(--gray-600)">
                    <?= $row['feedback'] ? nl2br(htmlspecialchars(substr($row['feedback'],0,80))).(strlen($row['feedback'])>80?'...':'') : '<span style="color:var(--gray-300)">—</span>' ?>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php include '../layout/footer.php'; ?>
