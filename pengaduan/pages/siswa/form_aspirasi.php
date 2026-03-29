<?php
session_start();
require_once '../../config/koneksi.php';
requireLogin('siswa');

$nis = $_SESSION['nis'];
$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kategori = (int)$_POST['id_kategori'];
    $lokasi      = sanitize($_POST['lokasi']);
    $ket         = sanitize($_POST['ket']);
    $foto_name   = null;

    // Validasi
    if (!$id_kategori || !$lokasi || !$ket) {
        $err = 'Semua field wajib diisi!';
    } else {
        // Upload foto (opsional)
        if (!empty($_FILES['foto']['name'])) {
            $allowed = ['jpg','jpeg','png','gif','webp'];
            $ext     = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $err = 'Format foto tidak didukung! (jpg, png, gif, webp)';
            } elseif ($_FILES['foto']['size'] > 3 * 1024 * 1024) {
                $err = 'Ukuran foto maksimal 3MB!';
            } else {
                $upload_dir = '../../uploads/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
                $foto_name = 'aspirasi_' . time() . '_' . $nis . '.' . $ext;
                move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto_name);
            }
        }

        if (!$err) {
            $st = $conn->prepare("INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket, foto) VALUES (?,?,?,?,?)");
            $st->bind_param('iisss', $nis, $id_kategori, $lokasi, $ket, $foto_name);
            $st->execute();
            $id_pelaporan = $conn->insert_id;

            // Buat record aspirasi dengan status Menunggu
            $st2 = $conn->prepare("INSERT INTO aspirasi (id_pelaporan, status, id_kategori) VALUES (?,?,?)");
            $status = 'Menunggu';
            $st2->bind_param('isi', $id_pelaporan, $status, $id_kategori);
            $st2->execute();

            $msg = 'Aspirasi berhasil dikirim! Tim sekolah akan segera meninjau laporan Anda.';
        }
    }
}

$kategoris = $conn->query("SELECT * FROM kategori ORDER BY ket_kategori");

$pageTitle  = 'Form Aspirasi';
$activeMenu = 'form';
include '../layout/header.php';
?>

<div style="max-width:680px">
    <div class="breadcrumb">
        <a href="dashboard.php">Beranda</a>
        <span class="sep">/</span>
        <span>Buat Aspirasi</span>
    </div>

    <?php if ($msg): ?>
    <div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $msg ?></div>
    <?php endif; ?>
    <?php if ($err): ?>
    <div class="alert alert-danger"><i class="fa fa-circle-exclamation"></i> <?= $err ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <span class="card-title">✍️ Form Aspirasi Siswa</span>
        </div>
        <div class="card-body">
            <div class="alert alert-info" style="margin-bottom:20px">
                <i class="fa fa-circle-info"></i>
                Sampaikan aspirasi atau keluhan terkait sarana dan prasarana sekolah. Aspirasi akan ditinjau oleh admin.
            </div>

            <form method="POST" enctype="multipart/form-data">
                <!-- Info siswa -->
                <div style="background:var(--gray-50);border-radius:var(--radius-sm);padding:14px;margin-bottom:20px;border:1px solid var(--gray-200)">
                    <div style="font-size:12px;color:var(--gray-500);margin-bottom:4px">Data Pelapor</div>
                    <div style="font-weight:600"><?= htmlspecialchars($_SESSION['nama']) ?></div>
                    <div style="font-size:12px;color:var(--gray-500)">Kelas <?= htmlspecialchars($_SESSION['kelas']) ?> · NIS <?= $nis ?></div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    <div class="form-group">
                        <label class="form-label">Kategori Masalah <span style="color:red">*</span></label>
                        <select name="id_kategori" class="form-control" required>
                            <option value="">— Pilih Kategori —</option>
                            <?php while($k=$kategoris->fetch_assoc()): ?>
                            <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['ket_kategori']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lokasi / Tempat <span style="color:red">*</span></label>
                        <input type="text" name="lokasi" class="form-control" placeholder="mis. Kelas XII RPL 1, Toilet Utara..." required maxlength="50">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Masalah <span style="color:red">*</span></label>
                    <textarea name="ket" class="form-control" rows="5" placeholder="Jelaskan secara detail masalah yang Anda temukan..." required maxlength="500"></textarea>
                    <div style="font-size:11px;color:var(--gray-400);margin-top:4px">Maks. 500 karakter</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Foto Pendukung <span style="color:var(--gray-400);font-weight:400">(opsional, maks. 3MB)</span></label>
                    <input type="file" name="foto" class="form-control" accept="image/*" onchange="previewFoto(this)" style="padding:8px">
                    <img id="fotoPreview" class="photo-preview" alt="Preview foto">
                </div>

                <div style="display:flex;gap:10px;margin-top:8px">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-paper-plane"></i> Kirim Aspirasi
                    </button>
                    <a href="dashboard.php" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewFoto(input) {
    const preview = document.getElementById('fotoPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include '../layout/footer.php'; ?>
