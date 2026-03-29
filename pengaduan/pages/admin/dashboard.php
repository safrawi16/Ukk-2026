<?php
session_start();
require_once '../../config/koneksi.php';
requireLogin('admin');

// Stats
$total    = $conn->query("SELECT COUNT(*) c FROM input_aspirasi")->fetch_assoc()['c'];
$menunggu = $conn->query("SELECT COUNT(*) c FROM aspirasi WHERE status='Menunggu'")->fetch_assoc()['c'];
$proses   = $conn->query("SELECT COUNT(*) c FROM aspirasi WHERE status='Proses'")->fetch_assoc()['c'];
$selesai  = $conn->query("SELECT COUNT(*) c FROM aspirasi WHERE status='Selesai'")->fetch_assoc()['c'];

// Recent aspirasi
$recent = $conn->query("
    SELECT ia.*, s.nama_siswa, s.kelas, k.ket_kategori, a.status, a.id_aspirasi
    FROM input_aspirasi ia
    LEFT JOIN siswa s ON ia.nis = s.nis
    LEFT JOIN kategori k ON ia.id_kategori = k.id_kategori
    LEFT JOIN aspirasi a ON ia.id_pelaporan = a.id_pelaporan
    ORDER BY ia.created_at DESC LIMIT 8
");

// Per kategori
$per_kategori = $conn->query("
    SELECT k.ket_kategori, COUNT(ia.id_pelaporan) total
    FROM kategori k
    LEFT JOIN input_aspirasi ia ON k.id_kategori = ia.id_kategori
    GROUP BY k.id_kategori ORDER BY total DESC LIMIT 5
");

$pageTitle  = 'Dashboard Admin';
$activeMenu = 'dashboard';
include '../layout/header.php';
?>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">📋</div>
        <div>
            <div class="stat-number"><?= $total ?></div>
            <div class="stat-label">Total Aspirasi</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow">⏳</div>
        <div>
            <div class="stat-number"><?= $menunggu ?></div>
            <div class="stat-label">Menunggu</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon indigo">⚙️</div>
        <div>
            <div class="stat-number"><?= $proses ?></div>
            <div class="stat-label">Sedang Diproses</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div>
            <div class="stat-number"><?= $selesai ?></div>
            <div class="stat-label">Selesai</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">

<!-- Aspirasi Terbaru -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Aspirasi Terbaru</span>
        <a href="aspirasi.php" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Siswa</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no=1; while($row = $recent->fetch_assoc()): ?>
                <tr>
                    <td style="color:var(--gray-400)"><?= $no++ ?></td>
                    <td>
                        <div style="font-weight:600"><?= htmlspecialchars($row['nama_siswa']) ?></div>
                        <div style="font-size:11px;color:var(--gray-400)"><?= $row['kelas'] ?></div>
                    </td>
                    <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
                    <td><?= htmlspecialchars($row['lokasi']) ?></td>
                    <td><?= badgeStatus($row['status'] ?? 'Menunggu') ?></td>
                    <td>
                        <a href="aspirasi.php?detail=<?= $row['id_pelaporan'] ?>" class="btn btn-outline btn-sm btn-icon" title="Detail">
                            <i class="fa fa-eye"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Top Kategori -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Top Kategori</span>
    </div>
    <div class="card-body">
        <?php while($row = $per_kategori->fetch_assoc()):
            $pct = $total > 0 ? round($row['total']/$total*100) : 0;
        ?>
        <div style="margin-bottom:16px;">
            <div style="display:flex;justify-content:space-between;font-size:13px;font-weight:600;margin-bottom:5px;">
                <span><?= htmlspecialchars($row['ket_kategori']) ?></span>
                <span style="color:var(--gray-400)"><?= $row['total'] ?></span>
            </div>
            <div style="background:var(--gray-100);border-radius:100px;height:6px;">
                <div style="background:var(--primary);height:6px;border-radius:100px;width:<?= $pct ?>%"></div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

</div>

<?php include '../layout/footer.php'; ?>
