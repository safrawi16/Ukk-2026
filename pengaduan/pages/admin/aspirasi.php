<?php
session_start();
require_once '../../config/koneksi.php';
requireLogin('admin');

$msg = '';

// Handle update status & feedback
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update') {
        $id_aspirasi = (int)$_POST['id_aspirasi'];
        $status      = sanitize($_POST['status']);
        $feedback    = sanitize($_POST['feedback']);
        
        // Cek apakah aspirasi sudah ada
        $cek = $conn->prepare("SELECT id_aspirasi FROM aspirasi WHERE id_pelaporan=?");
        $cek->bind_param('i', $id_aspirasi);
        $cek->execute();
        
        if ($cek->get_result()->num_rows > 0) {
            $stmt = $conn->prepare("UPDATE aspirasi SET status=?, feedback=? WHERE id_pelaporan=?");
            $stmt->bind_param('ssi', $status, $feedback, $id_aspirasi);
        } else {
            // Ambil id_kategori dari input_aspirasi
            $kat = $conn->query("SELECT id_kategori FROM input_aspirasi WHERE id_pelaporan=$id_aspirasi")->fetch_assoc();
            $stmt = $conn->prepare("INSERT INTO aspirasi (id_pelaporan, status, id_kategori, feedback) VALUES (?,?,?,?)");
            $stmt->bind_param('isis', $id_aspirasi, $status, $kat['id_kategori'], $feedback);
        }
        $stmt->execute();
        $msg = 'Status aspirasi berhasil diperbarui!';
    }
}

// Filters
$where = '1=1';
$params = [];
$types  = '';

if (!empty($_GET['status'])) {
    $where .= " AND a.status=?";
    $params[] = $_GET['status'];
    $types   .= 's';
}
if (!empty($_GET['kategori'])) {
    $where .= " AND ia.id_kategori=?";
    $params[] = (int)$_GET['kategori'];
    $types   .= 'i';
}
if (!empty($_GET['kelas'])) {
    $where .= " AND s.kelas=?";
    $params[] = $_GET['kelas'];
    $types   .= 's';
}
if (!empty($_GET['search'])) {
    $where .= " AND (s.nama_siswa LIKE ? OR ia.lokasi LIKE ? OR ia.ket LIKE ?)";
    $q = '%'.$_GET['search'].'%';
    $params[] = $q; $params[] = $q; $params[] = $q;
    $types   .= 'sss';
}

// Pagination
$per_page = 10;
$page     = max(1, (int)($_GET['page'] ?? 1));
$offset   = ($page - 1) * $per_page;

$count_sql = "SELECT COUNT(*) c FROM input_aspirasi ia
    LEFT JOIN siswa s ON ia.nis=s.nis
    LEFT JOIN kategori k ON ia.id_kategori=k.id_kategori
    LEFT JOIN aspirasi a ON ia.id_pelaporan=a.id_pelaporan
    WHERE $where";
if (!empty($params)) {
    $st = $conn->prepare($count_sql);
    $st->bind_param($types, ...$params);
    $st->execute();
    $total_rows = $st->get_result()->fetch_assoc()['c'];
} else {
    $total_rows = $conn->query($count_sql)->fetch_assoc()['c'];
}
$total_pages = ceil($total_rows / $per_page);

$sql = "SELECT ia.*, s.nama_siswa, s.kelas, k.ket_kategori,
        COALESCE(a.status,'Menunggu') as status, a.feedback, a.id_aspirasi
        FROM input_aspirasi ia
        LEFT JOIN siswa s ON ia.nis=s.nis
        LEFT JOIN kategori k ON ia.id_kategori=k.id_kategori
        LEFT JOIN aspirasi a ON ia.id_pelaporan=a.id_pelaporan
        WHERE $where ORDER BY ia.created_at DESC LIMIT $per_page OFFSET $offset";

if (!empty($params)) {
    $st = $conn->prepare($sql);
    $st->bind_param($types, ...$params);
    $st->execute();
    $rows = $st->get_result();
} else {
    $rows = $conn->query($sql);
}

// Detail view
$detail = null;
if (!empty($_GET['detail'])) {
    $did = (int)$_GET['detail'];
    $detail = $conn->query("
        SELECT ia.*, s.nama_siswa, s.kelas, k.ket_kategori,
        COALESCE(a.status,'Menunggu') as status, a.feedback, a.id_aspirasi
        FROM input_aspirasi ia
        LEFT JOIN siswa s ON ia.nis=s.nis
        LEFT JOIN kategori k ON ia.id_kategori=k.id_kategori
        LEFT JOIN aspirasi a ON ia.id_pelaporan=a.id_pelaporan
        WHERE ia.id_pelaporan=$did
    ")->fetch_assoc();
}

$kategoris = $conn->query("SELECT * FROM kategori ORDER BY ket_kategori");
$kelases   = $conn->query("SELECT DISTINCT kelas FROM siswa ORDER BY kelas");

$pageTitle  = 'Manajemen Aspirasi';
$activeMenu = 'aspirasi';
include '../layout/header.php';
?>

<?php if ($msg): ?>
<div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $msg ?></div>
<?php endif; ?>

<?php if ($detail): ?>
<!-- DETAIL VIEW -->
<div class="breadcrumb">
    <a href="aspirasi.php">Aspirasi</a>
    <span class="sep">/</span>
    <span>Detail #<?= $detail['id_pelaporan'] ?></span>
</div>

<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start">
<div class="card">
    <div class="card-header">
        <span class="card-title">Detail Aspirasi #<?= $detail['id_pelaporan'] ?></span>
        <?= badgeStatus($detail['status']) ?>
    </div>
    <div class="card-body">
        <div class="detail-grid">
            <div class="detail-item">
                <div class="label">Nama Siswa</div>
                <div class="value"><?= htmlspecialchars($detail['nama_siswa']) ?></div>
            </div>
            <div class="detail-item">
                <div class="label">Kelas</div>
                <div class="value"><?= htmlspecialchars($detail['kelas']) ?></div>
            </div>
            <div class="detail-item">
                <div class="label">NIS</div>
                <div class="value"><?= $detail['nis'] ?></div>
            </div>
            <div class="detail-item">
                <div class="label">Kategori</div>
                <div class="value"><?= htmlspecialchars($detail['ket_kategori']) ?></div>
            </div>
            <div class="detail-item">
                <div class="label">Lokasi</div>
                <div class="value"><?= htmlspecialchars($detail['lokasi']) ?></div>
            </div>
            <div class="detail-item">
                <div class="label">Tanggal</div>
                <div class="value"><?= formatTanggal($detail['created_at']) ?></div>
            </div>
            <div class="detail-item full">
                <div class="label">Keterangan</div>
                <div class="feedback-box"><?= nl2br(htmlspecialchars($detail['ket'])) ?></div>
            </div>
            <?php if ($detail['foto']): ?>
            <div class="detail-item full">
                <div class="label">Foto Pendukung</div>
                <img src="../../uploads/<?= htmlspecialchars($detail['foto']) ?>" style="max-height:220px;border-radius:8px;margin-top:8px;object-fit:cover">
            </div>
            <?php endif; ?>
            <?php if ($detail['feedback']): ?>
            <div class="detail-item full">
                <div class="label">Umpan Balik Admin</div>
                <div class="feedback-box" style="background:#eff6ff;border-color:#bfdbfe">
                    <?= nl2br(htmlspecialchars($detail['feedback'])) ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Update Form -->
<div class="card">
    <div class="card-header"><span class="card-title">Update Status</span></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id_aspirasi" value="<?= $detail['id_pelaporan'] ?>">
            <div class="form-group">
                <label class="form-label">Status Penyelesaian</label>
                <select name="status" class="form-control">
                    <option value="Menunggu" <?= $detail['status']==='Menunggu'?'selected':'' ?>>⏳ Menunggu</option>
                    <option value="Proses"   <?= $detail['status']==='Proses'?'selected':'' ?>>⚙️ Proses</option>
                    <option value="Selesai"  <?= $detail['status']==='Selesai'?'selected':'' ?>>✅ Selesai</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Umpan Balik / Keterangan</label>
                <textarea name="feedback" class="form-control" rows="5" placeholder="Tuliskan tanggapan atau progres perbaikan..."><?= htmlspecialchars($detail['feedback'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">
                <i class="fa fa-save"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>
</div>

<?php else: ?>
<!-- LIST VIEW -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Aspirasi</span>
        <span style="font-size:12px;color:var(--gray-400)"><?= $total_rows ?> data</span>
    </div>
    <div class="card-body" style="padding-bottom:0">
        <form method="GET" class="filter-row" style="margin-bottom:16px">
            <input type="text" name="search" class="form-control" placeholder="🔍 Cari nama, lokasi..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" style="flex:1;min-width:180px">
            <select name="status" class="form-control">
                <option value="">Semua Status</option>
                <option value="Menunggu" <?= ($_GET['status']??'')==='Menunggu'?'selected':'' ?>>Menunggu</option>
                <option value="Proses"   <?= ($_GET['status']??'')==='Proses'?'selected':'' ?>>Proses</option>
                <option value="Selesai"  <?= ($_GET['status']??'')==='Selesai'?'selected':'' ?>>Selesai</option>
            </select>
            <select name="kategori" class="form-control">
                <option value="">Semua Kategori</option>
                <?php
                $kategoris->data_seek(0);
                while($k=$kategoris->fetch_assoc()):
                ?>
                <option value="<?= $k['id_kategori'] ?>" <?= ($_GET['kategori']??'')==$k['id_kategori']?'selected':'' ?>>
                    <?= htmlspecialchars($k['ket_kategori']) ?>
                </option>
                <?php endwhile; ?>
            </select>
            <select name="kelas" class="form-control">
                <option value="">Semua Kelas</option>
                <?php while($kl=$kelases->fetch_assoc()): ?>
                <option value="<?= $kl['kelas'] ?>" <?= ($_GET['kelas']??'')===$kl['kelas']?'selected':'' ?>>
                    <?= htmlspecialchars($kl['kelas']) ?>
                </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filter</button>
            <a href="aspirasi.php" class="btn btn-outline">Reset</a>
        </form>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Siswa / Kelas</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($rows->num_rows === 0): ?>
                <tr><td colspan="8"><div class="empty-state"><div class="icon">📭</div><h3>Belum ada aspirasi</h3></div></td></tr>
            <?php else: $no = $offset+1; while($row=$rows->fetch_assoc()): ?>
                <tr>
                    <td style="color:var(--gray-400)"><?= $no++ ?></td>
                    <td style="white-space:nowrap;font-size:12px"><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                    <td>
                        <div style="font-weight:600"><?= htmlspecialchars($row['nama_siswa']) ?></div>
                        <div style="font-size:11px;color:var(--gray-400)"><?= $row['kelas'] ?> · NIS <?= $row['nis'] ?></div>
                    </td>
                    <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
                    <td><?= htmlspecialchars($row['lokasi']) ?></td>
                    <td style="max-width:200px">
                        <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                            <?= htmlspecialchars($row['ket']) ?>
                        </div>
                    </td>
                    <td><?= badgeStatus($row['status']) ?></td>
                    <td>
                        <a href="?detail=<?= $row['id_pelaporan'] ?>" class="btn btn-primary btn-sm btn-icon" title="Detail & Update">
                            <i class="fa fa-pen-to-square"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div class="pagination">
        <?php for($p=1;$p<=$total_pages;$p++): 
            $qs = http_build_query(array_merge($_GET, ['page'=>$p]));
        ?>
        <a href="?<?= $qs ?>" class="page-link <?= $p==$page?'active':'' ?>"><?= $p ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php include '../layout/footer.php'; ?>
