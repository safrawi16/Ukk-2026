<?php
session_start();
require_once '../../config/koneksi.php';
requireLogin('admin');

$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $nis   = (int)$_POST['nis'];
        $nama  = sanitize($_POST['nama_siswa']);
        $kelas = sanitize($_POST['kelas']);
        $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $cek = $conn->query("SELECT nis FROM siswa WHERE nis=$nis");
        if ($cek->num_rows > 0) {
            $err = 'NIS sudah terdaftar!';
        } else {
            $st = $conn->prepare("INSERT INTO siswa (nis, nama_siswa, kelas, password) VALUES (?,?,?,?)");
            $st->bind_param('isss', $nis, $nama, $kelas, $pass);
            $st->execute();
            $msg = "Siswa '$nama' berhasil ditambahkan!";
        }
    } elseif ($action === 'delete') {
        $nis = (int)$_POST['nis'];
        $conn->query("DELETE FROM siswa WHERE nis=$nis");
        $msg = 'Data siswa berhasil dihapus!';
    } elseif ($action === 'reset_pass') {
        $nis  = (int)$_POST['nis'];
        $pass = password_hash('siswa123', PASSWORD_DEFAULT);
        $conn->query("UPDATE siswa SET password='$pass' WHERE nis=$nis");
        $msg = 'Password berhasil direset ke: siswa123';
    }
}

$search = $_GET['search'] ?? '';
$sql = "SELECT s.*, COUNT(ia.id_pelaporan) jumlah
        FROM siswa s
        LEFT JOIN input_aspirasi ia ON s.nis=ia.nis";
if ($search) $sql .= " WHERE s.nama_siswa LIKE '%$search%' OR s.kelas LIKE '%$search%'";
$sql .= " GROUP BY s.nis ORDER BY s.nama_siswa";
$rows = $conn->query($sql);

$pageTitle  = 'Data Siswa';
$activeMenu = 'siswa';
include '../layout/header.php';
?>

<?php if ($msg): ?><div class="alert alert-success"><i class="fa fa-check"></i> <?= $msg ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><i class="fa fa-x"></i> <?= $err ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start">

<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Siswa</span>
        <form method="GET" class="filter-row">
            <input type="text" name="search" class="form-control" placeholder="Cari nama/kelas..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-search"></i></button>
        </form>
    </div>
    <div class="table-responsive">
        <table>
            <thead><tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>Aspirasi</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php while($row=$rows->fetch_assoc()): ?>
            <tr>
                <td><code style="font-size:12px"><?= $row['nis'] ?></code></td>
                <td><strong><?= htmlspecialchars($row['nama_siswa']) ?></strong></td>
                <td><?= htmlspecialchars($row['kelas']) ?></td>
                <td><span class="badge badge-info"><?= $row['jumlah'] ?></span></td>
                <td style="display:flex;gap:6px">
                    <form method="POST" onsubmit="return confirm('Reset password ke siswa123?')">
                        <input type="hidden" name="action" value="reset_pass">
                        <input type="hidden" name="nis" value="<?= $row['nis'] ?>">
                        <button type="submit" class="btn btn-warning btn-sm" title="Reset Password">
                            <i class="fa fa-key"></i>
                        </button>
                    </form>
                    <?php if ($row['jumlah'] == 0): ?>
                    <form method="POST" onsubmit="return confirm('Hapus data siswa ini?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="nis" value="<?= $row['nis'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tambah Siswa -->
<div class="card">
    <div class="card-header"><span class="card-title">Tambah Siswa</span></div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label class="form-label">NIS</label>
                <input type="number" name="nis" class="form-control" placeholder="1234567890" required>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_siswa" class="form-control" placeholder="Nama siswa" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <input type="text" name="kelas" class="form-control" placeholder="mis. XII RPL 1" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" value="siswa123" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">
                <i class="fa fa-user-plus"></i> Tambah Siswa
            </button>
        </form>
    </div>
</div>

</div>

<?php include '../layout/footer.php'; ?>
