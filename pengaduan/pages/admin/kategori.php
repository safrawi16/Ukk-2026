<?php
session_start();
require_once '../../config/koneksi.php';
requireLogin('admin');

$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $ket = sanitize($_POST['ket_kategori'] ?? '');
        if (strlen($ket) < 2) { $err = 'Nama kategori terlalu pendek!'; }
        else {
            $st = $conn->prepare("INSERT INTO kategori (ket_kategori) VALUES (?)");
            $st->bind_param('s', $ket);
            $st->execute();
            $msg = "Kategori '$ket' berhasil ditambahkan!";
        }
    } elseif ($action === 'edit') {
        $id  = (int)$_POST['id_kategori'];
        $ket = sanitize($_POST['ket_kategori'] ?? '');
        $st  = $conn->prepare("UPDATE kategori SET ket_kategori=? WHERE id_kategori=?");
        $st->bind_param('si', $ket, $id);
        $st->execute();
        $msg = 'Kategori berhasil diperbarui!';
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id_kategori'];
        $conn->query("DELETE FROM kategori WHERE id_kategori=$id");
        $msg = 'Kategori berhasil dihapus!';
    }
}

$rows = $conn->query("
    SELECT k.*, COUNT(ia.id_pelaporan) jumlah
    FROM kategori k
    LEFT JOIN input_aspirasi ia ON k.id_kategori=ia.id_kategori
    GROUP BY k.id_kategori ORDER BY k.ket_kategori
");

$pageTitle  = 'Manajemen Kategori';
$activeMenu = 'kategori';
include '../layout/header.php';
?>

<?php if ($msg): ?><div class="alert alert-success"><i class="fa fa-check"></i> <?= $msg ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><i class="fa fa-x"></i> <?= $err ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start">

<!-- Tabel -->
<div class="card">
    <div class="card-header"><span class="card-title">Daftar Kategori</span></div>
    <div class="table-responsive">
        <table>
            <thead><tr><th>#</th><th>Nama Kategori</th><th>Jumlah Aspirasi</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $no=1; while($row=$rows->fetch_assoc()): ?>
            <tr>
                <td style="color:var(--gray-400)"><?= $no++ ?></td>
                <td><strong><?= htmlspecialchars($row['ket_kategori']) ?></strong></td>
                <td><span class="badge badge-info"><?= $row['jumlah'] ?> aspirasi</span></td>
                <td style="display:flex;gap:6px">
                    <button class="btn btn-warning btn-sm btn-icon" title="Edit"
                        onclick="editKategori(<?= $row['id_kategori'] ?>, '<?= addslashes($row['ket_kategori']) ?>')">
                        <i class="fa fa-pen"></i>
                    </button>
                    <?php if ($row['jumlah'] == 0): ?>
                    <form method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id_kategori" value="<?= $row['id_kategori'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm btn-icon"><i class="fa fa-trash"></i></button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tambah/Edit -->
<div class="card" id="formCard">
    <div class="card-header"><span class="card-title" id="formTitle">Tambah Kategori</span></div>
    <div class="card-body">
        <form method="POST" id="katForm">
            <input type="hidden" name="action" value="add" id="formAction">
            <input type="hidden" name="id_kategori" id="editId">
            <div class="form-group">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="ket_kategori" class="form-control" id="katInput" placeholder="mis. Toilet, Laboratorium..." required maxlength="30">
                <div style="font-size:11px;color:var(--gray-400);margin-top:4px">Maks. 30 karakter</div>
            </div>
            <div style="display:flex;gap:8px">
                <button type="submit" class="btn btn-primary" id="submitBtn"><i class="fa fa-plus"></i> Tambah</button>
                <button type="button" class="btn btn-outline" onclick="resetForm()">Reset</button>
            </div>
        </form>
    </div>
</div>

</div>

<script>
function editKategori(id, nama) {
    document.getElementById('formTitle').textContent = 'Edit Kategori';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('editId').value = id;
    document.getElementById('katInput').value = nama;
    document.getElementById('submitBtn').innerHTML = '<i class="fa fa-save"></i> Simpan';
    document.getElementById('katInput').focus();
}
function resetForm() {
    document.getElementById('formTitle').textContent = 'Tambah Kategori';
    document.getElementById('formAction').value = 'add';
    document.getElementById('editId').value = '';
    document.getElementById('katInput').value = '';
    document.getElementById('submitBtn').innerHTML = '<i class="fa fa-plus"></i> Tambah';
}
</script>

<?php include '../layout/footer.php'; ?>
