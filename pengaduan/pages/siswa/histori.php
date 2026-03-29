<?php
session_start();
require_once '../../config/koneksi.php';
requireLogin('siswa');

$nis = $_SESSION['nis'];

// Filter
$where = "ia.nis=$nis";
if (!empty($_GET['status'])) {
    $s = sanitize($_GET['status']);
    $where .= " AND COALESCE(a.status,'Menunggu')='$s'";
}
if (!empty($_GET['kategori'])) {
    $kid = (int)$_GET['kategori'];
    $where .= " AND ia.id_kategori=$kid";
}

$rows = $conn->query("
    SELECT ia.*, k.ket_kategori,
    COALESCE(a.status,'Menunggu') as status, a.feedback, a.updated_at as tgl_update
    FROM input_aspirasi ia
    LEFT JOIN kategori k ON ia.id_kategori=k.id_kategori
    LEFT JOIN aspirasi a ON ia.id_pelaporan=a.id_pelaporan
    WHERE $where ORDER BY ia.created_at DESC
");

$kategoris = $conn->query("SELECT * FROM kategori ORDER BY ket_kategori");

$pageTitle  = 'Riwayat Aspirasi';
$activeMenu = 'histori';
include '../layout/header.php';
?>

<div class="breadcrumb">
    <a href="dashboard.php">Beranda</a>
    <span class="sep">/</span>
    <span>Riwayat Aspirasi</span>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Riwayat Aspirasi Saya</span>
        <a href="form_aspirasi.php" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Buat Baru</a>
    </div>
    <div class="card-body" style="padding-bottom:0">
        <form method="GET" class="filter-row" style="margin-bottom:12px">
            <select name="status" class="form-control">
                <option value="">Semua Status</option>
                <option value="Menunggu" <?= ($_GET['status']??'')==='Menunggu'?'selected':'' ?>>⏳ Menunggu</option>
                <option value="Proses"   <?= ($_GET['status']??'')==='Proses'?'selected':'' ?>>⚙️ Proses</option>
                <option value="Selesai"  <?= ($_GET['status']??'')==='Selesai'?'selected':'' ?>>✅ Selesai</option>
            </select>
            <select name="kategori" class="form-control">
                <option value="">Semua Kategori</option>
                <?php while($k=$kategoris->fetch_assoc()): ?>
                <option value="<?= $k['id_kategori'] ?>" <?= ($_GET['kategori']??'')==$k['id_kategori']?'selected':'' ?>>
                    <?= htmlspecialchars($k['ket_kategori']) ?>
                </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
            <a href="histori.php" class="btn btn-outline btn-sm">Reset</a>
        </form>
    </div>

    <?php if ($rows->num_rows === 0): ?>
    <div class="empty-state">
        <div class="icon">📭</div>
        <h3>Tidak ada aspirasi ditemukan</h3>
    </div>
    <?php else: ?>
    <!-- Card view -->
    <div style="padding:16px 20px;display:grid;gap:12px">
    <?php while($row=$rows->fetch_assoc()): ?>
    <div style="border:1.5px solid var(--gray-200);border-radius:var(--radius);padding:18px;transition:box-shadow .2s" onmouseover="this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.boxShadow='none'">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:12px">
            <div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                    <span style="font-weight:700;font-size:14px"><?= htmlspecialchars($row['ket_kategori']) ?></span>
                    <?= badgeStatus($row['status']) ?>
                </div>
                <div style="font-size:12px;color:var(--gray-400);margin-top:3px">
                    📍 <?= htmlspecialchars($row['lokasi']) ?> &nbsp;·&nbsp;
                    📅 <?= formatTanggal($row['created_at']) ?>
                </div>
            </div>
            <span style="font-size:12px;color:var(--gray-400);white-space:nowrap">#<?= $row['id_pelaporan'] ?></span>
        </div>

        <div style="font-size:13.5px;color:var(--gray-700);background:var(--gray-50);padding:12px;border-radius:8px;margin-bottom:<?= $row['feedback'] ? '12px' : '0' ?>">
            <?= nl2br(htmlspecialchars($row['ket'])) ?>
        </div>

        <?php if ($row['foto']): ?>
        <div style="margin-bottom:12px">
            <img src="../../uploads/<?= htmlspecialchars($row['foto']) ?>"
                 style="max-height:160px;border-radius:8px;object-fit:cover;cursor:pointer"
                 onclick="window.open('../../uploads/<?= htmlspecialchars($row['foto']) ?>','_blank')">
        </div>
        <?php endif; ?>

        <?php if ($row['feedback']): ?>
        <div style="border-left:3px solid var(--primary);padding:10px 14px;background:#eff6ff;border-radius:0 8px 8px 0">
            <div style="font-size:11px;color:var(--primary);font-weight:700;margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">
                💬 Tanggapan Admin
            </div>
            <div style="font-size:13px;color:var(--gray-700)"><?= nl2br(htmlspecialchars($row['feedback'])) ?></div>
            <?php if ($row['tgl_update']): ?>
            <div style="font-size:11px;color:var(--gray-400);margin-top:6px">
                Diperbarui: <?= formatTanggal($row['tgl_update']) ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<?php include '../layout/footer.php'; ?>
