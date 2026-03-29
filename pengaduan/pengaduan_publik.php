<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengaduan Sarana Sekolah</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

:root {
    --primary: #1a56db;
    --primary-dark: #1e40af;
    --primary-light: #dbeafe;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --gray-900: #111827;
    --gray-700: #374151;
    --gray-600: #4b5563;
    --gray-500: #6b7280;
    --gray-400: #9ca3af;
    --gray-300: #d1d5db;
    --gray-200: #e5e7eb;
    --gray-100: #f3f4f6;
    --gray-50: #f9fafb;
    --white: #ffffff;
    --radius: 12px;
    --radius-sm: 8px;
    --shadow: 0 4px 6px -1px rgba(0,0,0,.08);
    --shadow-md: 0 10px 15px -3px rgba(0,0,0,.08);
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 60%, #0f172a 100%);
    min-height: 100vh;
    padding: 20px;
    position: relative;
}
body::before {
    content: '';
    position: fixed; inset: 0;
    background: radial-gradient(ellipse at 20% 30%, rgba(26,86,219,.25) 0%, transparent 55%),
                radial-gradient(ellipse at 80% 70%, rgba(14,165,233,.15) 0%, transparent 55%);
    pointer-events: none;
}

/* HEADER */
.site-header {
    text-align: center;
    padding: 32px 20px 24px;
    position: relative;
}
.site-header .logo {
    width: 68px; height: 68px;
    background: linear-gradient(135deg, var(--primary), #0ea5e9);
    border-radius: 20px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 32px;
    margin-bottom: 16px;
    box-shadow: 0 8px 32px rgba(26,86,219,.4);
}
.site-header h1 {
    font-size: 28px;
    font-weight: 800;
    color: var(--white);
    margin-bottom: 6px;
}
.site-header p {
    font-size: 14px;
    color: rgba(255,255,255,.6);
}
.admin-link {
    position: absolute;
    top: 32px; right: 20px;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.2);
    color: rgba(255,255,255,.8);
    padding: 8px 16px;
    border-radius: 100px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    backdrop-filter: blur(10px);
    transition: all .2s;
    display: flex; align-items: center; gap: 6px;
}
.admin-link:hover { background: rgba(255,255,255,.2); color: white; }

/* NAV TABS */
.nav-tabs {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-bottom: 24px;
}
.nav-tab {
    padding: 10px 24px;
    border-radius: 100px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: 2px solid rgba(255,255,255,.2);
    background: rgba(255,255,255,.08);
    color: rgba(255,255,255,.7);
    transition: all .2s;
    text-decoration: none;
    display: flex; align-items: center; gap: 8px;
}
.nav-tab.active, .nav-tab:hover {
    background: var(--white);
    border-color: var(--white);
    color: var(--primary);
}

/* CARD */
.card {
    background: var(--white);
    border-radius: 20px;
    box-shadow: 0 24px 48px rgba(0,0,0,.3);
    max-width: 680px;
    margin: 0 auto 32px;
    overflow: hidden;
}
.card-header {
    padding: 24px 28px 20px;
    border-bottom: 1px solid var(--gray-100);
    display: flex; align-items: center; gap: 12px;
}
.card-header .icon-wrap {
    width: 44px; height: 44px;
    border-radius: 12px;
    background: var(--primary-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.card-header h2 { font-size: 18px; font-weight: 700; color: var(--gray-900); }
.card-header p { font-size: 12px; color: var(--gray-500); margin-top: 2px; }
.card-body { padding: 24px 28px; }

/* FORM */
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-group { margin-bottom: 18px; }
.form-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 6px;
}
.form-label .req { color: #ef4444; margin-left: 2px; }
.form-control {
    width: 100%;
    padding: 11px 14px;
    border: 1.5px solid var(--gray-300);
    border-radius: var(--radius-sm);
    font-size: 14px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: var(--gray-900);
    background: var(--white);
    transition: border-color .2s, box-shadow .2s;
    outline: none;
}
.form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(26,86,219,.12);
}
select.form-control {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%236b7280' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 36px;
}
textarea.form-control { resize: vertical; min-height: 100px; }

/* FILE UPLOAD */
.upload-area {
    border: 2px dashed var(--gray-300);
    border-radius: var(--radius);
    padding: 24px;
    text-align: center;
    cursor: pointer;
    transition: all .2s;
    position: relative;
}
.upload-area:hover, .upload-area.drag { border-color: var(--primary); background: var(--primary-light); }
.upload-area input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
.upload-area .upload-icon { font-size: 32px; margin-bottom: 8px; }
.upload-area p { font-size: 13px; color: var(--gray-500); }
.upload-area strong { color: var(--primary); }
.photo-preview {
    width: 100%; max-height: 220px;
    object-fit: cover;
    border-radius: var(--radius-sm);
    border: 1px solid var(--gray-200);
    margin-top: 10px;
    display: none;
}

/* SUBMIT BUTTON */
.btn-submit {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: var(--white);
    border: none;
    border-radius: var(--radius-sm);
    font-size: 15px;
    font-weight: 700;
    font-family: 'Plus Jakarta Sans', sans-serif;
    cursor: pointer;
    transition: all .2s;
    box-shadow: 0 4px 14px rgba(26,86,219,.35);
    display: flex; align-items: center; justify-content: center; gap: 8px;
    margin-top: 8px;
}
.btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(26,86,219,.45); }
.btn-submit:disabled { opacity: .6; cursor: not-allowed; transform: none; }

/* ALERTS */
.alert {
    padding: 14px 16px;
    border-radius: var(--radius-sm);
    font-size: 13.5px;
    margin-bottom: 20px;
    display: flex; align-items: flex-start; gap: 10px;
}
.alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
.alert-danger   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
.alert-info     { background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; }

/* SUCCESS STATE */
.success-state {
    text-align: center;
    padding: 40px 28px;
}
.success-state .check {
    width: 72px; height: 72px;
    background: #d1fae5;
    border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 32px;
    margin-bottom: 16px;
    animation: pop .4s ease;
}
@keyframes pop {
    0%   { transform: scale(0); }
    70%  { transform: scale(1.15); }
    100% { transform: scale(1); }
}
.success-state h3 { font-size: 20px; font-weight: 800; color: var(--gray-900); margin-bottom: 8px; }
.success-state p  { font-size: 14px; color: var(--gray-500); line-height: 1.6; }
.ticket-box {
    background: var(--gray-50);
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    padding: 16px;
    margin: 20px 0;
    font-size: 13px;
}
.ticket-box .no { font-size: 22px; font-weight: 800; color: var(--primary); letter-spacing: .05em; }
.btn-new {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 12px 28px;
    background: var(--primary);
    color: white;
    border-radius: var(--radius-sm);
    font-size: 14px; font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    border: none;
    font-family: 'Plus Jakarta Sans', sans-serif;
    transition: background .2s;
    margin-top: 8px;
}
.btn-new:hover { background: var(--primary-dark); }

/* CEK STATUS */
.status-result {
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius);
    overflow: hidden;
    margin-top: 16px;
}
.status-result-header {
    padding: 16px 20px;
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
    display: flex; align-items: center; justify-content: space-between;
}
.status-result-body { padding: 20px; }
.info-row {
    display: flex; gap: 8px;
    margin-bottom: 12px;
    font-size: 13.5px;
}
.info-row .lbl {
    width: 120px; flex-shrink: 0;
    color: var(--gray-500); font-weight: 500;
}
.info-row .val { color: var(--gray-900); font-weight: 600; flex: 1; }
.feedback-box {
    background: #eff6ff;
    border-left: 3px solid var(--primary);
    padding: 12px 16px;
    border-radius: 0 8px 8px 0;
    font-size: 13.5px;
    color: var(--gray-700);
    margin-top: 12px;
}
.feedback-box .fb-label {
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .05em;
    color: var(--primary); margin-bottom: 6px;
}

/* BADGE */
.badge {
    display: inline-flex; align-items: center;
    padding: 4px 12px;
    border-radius: 100px;
    font-size: 12px; font-weight: 700;
}
.badge-warning { background: #fef3c7; color: #92400e; }
.badge-info    { background: #e0e7ff; color: #3730a3; }
.badge-success { background: #d1fae5; color: #065f46; }

/* FOOTER */
.site-footer {
    text-align: center;
    padding: 20px;
    color: rgba(255,255,255,.3);
    font-size: 12px;
}

/* PROGRESS BAR STATUS */
.progress-steps {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0;
    margin: 16px 0;
}
.step {
    display: flex; flex-direction: column; align-items: center; gap: 6px;
    flex: 1;
    position: relative;
}
.step:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 14px; left: 50%; width: 100%;
    height: 2px;
    background: var(--gray-200);
    z-index: 0;
}
.step.done:not(:last-child)::after { background: var(--success); }
.step.active:not(:last-child)::after { background: var(--primary-light); }
.step-dot {
    width: 28px; height: 28px;
    border-radius: 50%;
    background: var(--gray-200);
    display: flex; align-items: center; justify-content: center;
    font-size: 13px;
    position: relative; z-index: 1;
    font-weight: 700;
    color: var(--gray-500);
}
.step.done .step-dot   { background: var(--success); color: white; }
.step.active .step-dot { background: var(--primary); color: white; }
.step-label { font-size: 11px; color: var(--gray-500); text-align: center; }
.step.done .step-label   { color: var(--success); font-weight: 600; }
.step.active .step-label { color: var(--primary); font-weight: 600; }

@media (max-width: 600px) {
    .form-row { grid-template-columns: 1fr; }
    .card-body { padding: 20px 18px; }
    .card-header { padding: 18px 18px 16px; }
    .site-header h1 { font-size: 22px; }
    .admin-link { position: static; margin-bottom: 12px; display: inline-flex; }
}
</style>
</head>
<body>

<?php
require_once 'config/koneksi.php';

$msg = ''; $err = ''; $id_baru = null;
$tab = $_GET['tab'] ?? 'form';

// Ambil kategori
$kategoris = $conn->query("SELECT * FROM kategori ORDER BY ket_kategori");

// ── PROSES FORM PENGADUAN ─────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'kirim') {
    $nis         = (int)($_POST['nis'] ?? 0);
    $nama        = sanitize($_POST['nama_siswa'] ?? '');
    $kelas       = sanitize($_POST['kelas'] ?? '');
    $id_kategori = (int)($_POST['id_kategori'] ?? 0);
    $lokasi      = sanitize($_POST['lokasi'] ?? '');
    $ket         = sanitize($_POST['ket'] ?? '');
    $foto_name   = null;

    if (!$nis || !$nama || !$kelas || !$id_kategori || !$lokasi || !$ket) {
        $err = 'Semua field bertanda (*) wajib diisi!';
        $tab = 'form';
    } else {
        // Pastikan siswa ada, kalau belum buat otomatis
        $cek = $conn->query("SELECT nis FROM siswa WHERE nis=$nis");
        if ($cek->num_rows === 0) {
            $pass_default = password_hash('siswa123', PASSWORD_DEFAULT);
            $st = $conn->prepare("INSERT INTO siswa (nis, nama_siswa, kelas, password) VALUES (?,?,?,?)");
            $st->bind_param('isss', $nis, $nama, $kelas, $pass_default);
            $st->execute();
        } else {
            // Update nama & kelas jika berubah
            $st = $conn->prepare("UPDATE siswa SET nama_siswa=?, kelas=? WHERE nis=?");
            $st->bind_param('ssi', $nama, $kelas, $nis);
            $st->execute();
        }

        // Upload foto
        if (!empty($_FILES['foto']['name'])) {
            $allowed = ['jpg','jpeg','png','gif','webp'];
            $ext     = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) {
                $err = 'Format foto tidak didukung!';
                $tab = 'form';
            } elseif ($_FILES['foto']['size'] > 3 * 1024 * 1024) {
                $err = 'Ukuran foto maksimal 3MB!';
                $tab = 'form';
            } else {
                $upload_dir = 'uploads/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
                $foto_name = 'foto_' . time() . '_' . $nis . '.' . $ext;
                move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $foto_name);
            }
        }

        if (!$err) {
            // Insert aspirasi
            $st = $conn->prepare("INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket, foto) VALUES (?,?,?,?,?)");
            $st->bind_param('iisss', $nis, $id_kategori, $lokasi, $ket, $foto_name);
            $st->execute();
            $id_baru = $conn->insert_id;

            // Insert record status
            $status = 'Menunggu';
            $st2 = $conn->prepare("INSERT INTO aspirasi (id_pelaporan, status, id_kategori) VALUES (?,?,?)");
            $st2->bind_param('isi', $id_baru, $status, $id_kategori);
            $st2->execute();

            $tab = 'sukses';
        }
    }
}

// ── CEK STATUS ────────────────────────────────────
$cek_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cek') {
    $no_lapor = (int)($_POST['no_laporan'] ?? 0);
    $nis_cek  = (int)($_POST['nis_cek'] ?? 0);

    if (!$no_lapor || !$nis_cek) {
        $err = 'Masukkan nomor laporan dan NIS!';
        $tab = 'cek';
    } else {
        $cek_result = $conn->query("
            SELECT ia.*, s.nama_siswa, s.kelas, k.ket_kategori,
            COALESCE(a.status,'Menunggu') as status, a.feedback, a.updated_at as tgl_update
            FROM input_aspirasi ia
            LEFT JOIN siswa s ON ia.nis=s.nis
            LEFT JOIN kategori k ON ia.id_kategori=k.id_kategori
            LEFT JOIN aspirasi a ON ia.id_pelaporan=a.id_pelaporan
            WHERE ia.id_pelaporan=$no_lapor AND ia.nis=$nis_cek
        ")->fetch_assoc();

        $tab = 'cek';
        if (!$cek_result) $err = 'Data tidak ditemukan. Periksa kembali nomor laporan dan NIS Anda.';
    }
}
?>

<!-- HEADER -->
<header class="site-header">
    <a href="admin_login.php" class="admin-link"><i class="fa fa-lock"></i> Login Admin</a>
    <div class="logo">🏫</div>
    <h1>Pengaduan Sarana Sekolah</h1>
    <p>Sampaikan aspirasi Anda untuk sekolah yang lebih baik</p>
</header>

<!-- NAV TABS -->
<div class="nav-tabs">
    <a href="?tab=form" class="nav-tab <?= $tab==='form'||$tab==='sukses'?'active':'' ?>">
        <i class="fa fa-pen-to-square"></i> Buat Pengaduan
    </a>
    <a href="?tab=cek" class="nav-tab <?= $tab==='cek'?'active':'' ?>">
        <i class="fa fa-magnifying-glass"></i> Cek Status
    </a>
</div>

<!-- ══ FORM PENGADUAN ══════════════════════════ -->
<?php if ($tab === 'form' || $tab === 'sukses'): ?>

<?php if ($tab === 'sukses'): ?>
<!-- SUCCESS STATE -->
<div class="card">
    <div class="success-state">
        <div class="check">✅</div>
        <h3>Pengaduan Berhasil Dikirim!</h3>
        <p>Terima kasih! Laporan Anda sudah diterima dan akan segera ditindaklanjuti oleh pihak sekolah.</p>
        <div class="ticket-box">
            <div style="font-size:12px;color:var(--gray-500);margin-bottom:4px">Nomor Laporan Anda</div>
            <div class="no">#<?= str_pad($id_baru, 5, '0', STR_PAD_LEFT) ?></div>
            <div style="font-size:12px;color:var(--gray-500);margin-top:6px">Simpan nomor ini untuk mengecek status pengaduan</div>
        </div>
        <button class="btn-new" onclick="window.location='pengaduan_publik.php'">
            <i class="fa fa-plus"></i> Buat Pengaduan Baru
        </button>
        &nbsp;
        <a href="?tab=cek" class="btn-new" style="background:var(--gray-700)">
            <i class="fa fa-magnifying-glass"></i> Cek Status
        </a>
    </div>
</div>
<?php else: ?>

<!-- FORM -->
<?php if ($err): ?>
<div style="max-width:680px;margin:0 auto 12px">
    <div class="alert alert-danger"><i class="fa fa-circle-exclamation"></i> <?= $err ?></div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <div class="icon-wrap">📝</div>
        <div>
            <h2>Form Aspirasi Siswa</h2>
            <p>Isi semua data dengan lengkap dan benar</p>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" id="formPengaduan">
            <input type="hidden" name="action" value="kirim">

            <!-- Data Diri -->
            <div style="margin-bottom:20px">
                <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--gray-400);margin-bottom:12px">
                    📋 Data Diri Siswa
                </div>
                <div class="form-row">
                    <div class="form-group" style="margin-bottom:0">
                        <label class="form-label">NIS <span class="req">*</span></label>
                        <input type="number" name="nis" class="form-control" placeholder="Nomor Induk Siswa"
                               value="<?= htmlspecialchars($_POST['nis'] ?? '') ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label class="form-label">Kelas <span class="req">*</span></label>
                        <input type="text" name="kelas" class="form-control" placeholder="mis. XII RPL 1"
                               value="<?= htmlspecialchars($_POST['kelas'] ?? '') ?>" required maxlength="10">
                    </div>
                </div>
                <div class="form-group" style="margin-top:16px;margin-bottom:0">
                    <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                    <input type="text" name="nama_siswa" class="form-control" placeholder="Nama lengkap sesuai data sekolah"
                           value="<?= htmlspecialchars($_POST['nama_siswa'] ?? '') ?>" required maxlength="100">
                </div>
            </div>

            <hr style="border:none;border-top:1.5px solid var(--gray-100);margin:20px 0">

            <!-- Detail Pengaduan -->
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--gray-400);margin-bottom:12px">
                🔧 Detail Pengaduan
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kategori Masalah <span class="req">*</span></label>
                    <select name="id_kategori" class="form-control" required>
                        <option value="">— Pilih Kategori —</option>
                        <?php
                        $kategoris->data_seek(0);
                        while($k=$kategoris->fetch_assoc()):
                        ?>
                        <option value="<?= $k['id_kategori'] ?>"
                            <?= ($_POST['id_kategori'] ?? '') == $k['id_kategori'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($k['ket_kategori']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Lokasi / Tempat <span class="req">*</span></label>
                    <input type="text" name="lokasi" class="form-control" placeholder="mis. Toilet Lt.2, Kelas XII A..."
                           value="<?= htmlspecialchars($_POST['lokasi'] ?? '') ?>" required maxlength="50">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Masalah <span class="req">*</span></label>
                <textarea name="ket" class="form-control" rows="5"
                    placeholder="Jelaskan masalah secara detail: kondisi saat ini, seberapa mengganggu, dan saran perbaikan jika ada..."
                    required maxlength="500"><?= htmlspecialchars($_POST['ket'] ?? '') ?></textarea>
                <div style="font-size:11px;color:var(--gray-400);margin-top:4px">Maks. 500 karakter</div>
            </div>

            <div class="form-group">
                <label class="form-label">Foto Pendukung <span style="color:var(--gray-400);font-weight:400">(opsional, maks. 3MB)</span></label>
                <div class="upload-area" id="uploadArea">
                    <input type="file" name="foto" accept="image/*" onchange="previewFoto(this)">
                    <div class="upload-icon">📷</div>
                    <p><strong>Klik untuk pilih foto</strong> atau seret ke sini</p>
                    <p style="font-size:11px;margin-top:4px">JPG, PNG, GIF, WebP</p>
                </div>
                <img id="fotoPreview" class="photo-preview" alt="Preview">
            </div>

            <button type="submit" class="btn-submit" id="submitBtn">
                <i class="fa fa-paper-plane"></i> Kirim Pengaduan
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- ══ CEK STATUS ══════════════════════════════ -->
<?php elseif ($tab === 'cek'): ?>

<?php if ($err): ?>
<div style="max-width:680px;margin:0 auto 12px">
    <div class="alert alert-danger"><i class="fa fa-circle-exclamation"></i> <?= $err ?></div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <div class="icon-wrap" style="background:#e0e7ff">🔍</div>
        <div>
            <h2>Cek Status Pengaduan</h2>
            <p>Masukkan nomor laporan dan NIS Anda</p>
        </div>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="cek">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nomor Laporan <span class="req">*</span></label>
                    <input type="number" name="no_laporan" class="form-control" placeholder="mis. 1, 2, 3..."
                           value="<?= htmlspecialchars($_POST['no_laporan'] ?? '') ?>" required>
                    <div style="font-size:11px;color:var(--gray-400);margin-top:4px">Cek nomor di bukti pengiriman</div>
                </div>
                <div class="form-group">
                    <label class="form-label">NIS Anda <span class="req">*</span></label>
                    <input type="number" name="nis_cek" class="form-control" placeholder="Nomor Induk Siswa"
                           value="<?= htmlspecialchars($_POST['nis_cek'] ?? '') ?>" required>
                </div>
            </div>
            <button type="submit" class="btn-submit">
                <i class="fa fa-magnifying-glass"></i> Cek Status
            </button>
        </form>

        <?php if ($cek_result): ?>
        <?php
        $status = $cek_result['status'];
        $steps = ['Menunggu' => 0, 'Proses' => 1, 'Selesai' => 2];
        $cur   = $steps[$status] ?? 0;
        $badgeMap = ['Menunggu'=>'badge-warning','Proses'=>'badge-info','Selesai'=>'badge-success'];
        ?>
        <div class="status-result">
            <div class="status-result-header">
                <div>
                    <div style="font-size:11px;color:var(--gray-500)">Nomor Laporan</div>
                    <div style="font-weight:800;font-size:16px;color:var(--primary)">#<?= str_pad($cek_result['id_pelaporan'],5,'0',STR_PAD_LEFT) ?></div>
                </div>
                <span class="badge <?= $badgeMap[$status] ?>"><?= $status ?></span>
            </div>
            <div class="status-result-body">

                <!-- Progress Steps -->
                <div class="progress-steps">
                    <div class="step <?= $cur>=0?'done':'' ?>">
                        <div class="step-dot"><?= $cur>0?'✓':'1' ?></div>
                        <div class="step-label">Diterima</div>
                    </div>
                    <div class="step <?= $cur>=1?($cur>1?'done':'active'):'' ?>">
                        <div class="step-dot"><?= $cur>1?'✓':'2' ?></div>
                        <div class="step-label">Diproses</div>
                    </div>
                    <div class="step <?= $cur>=2?'done':'' ?>">
                        <div class="step-dot"><?= $cur>=2?'✓':'3' ?></div>
                        <div class="step-label">Selesai</div>
                    </div>
                </div>

                <div class="info-row">
                    <span class="lbl">Nama</span>
                    <span class="val"><?= htmlspecialchars($cek_result['nama_siswa']) ?></span>
                </div>
                <div class="info-row">
                    <span class="lbl">Kelas</span>
                    <span class="val"><?= htmlspecialchars($cek_result['kelas']) ?></span>
                </div>
                <div class="info-row">
                    <span class="lbl">Kategori</span>
                    <span class="val"><?= htmlspecialchars($cek_result['ket_kategori']) ?></span>
                </div>
                <div class="info-row">
                    <span class="lbl">Lokasi</span>
                    <span class="val"><?= htmlspecialchars($cek_result['lokasi']) ?></span>
                </div>
                <div class="info-row">
                    <span class="lbl">Tanggal</span>
                    <span class="val"><?= formatTanggal($cek_result['created_at']) ?></span>
                </div>
                <div class="info-row" style="margin-bottom:0">
                    <span class="lbl">Keterangan</span>
                    <span class="val" style="font-weight:400"><?= nl2br(htmlspecialchars($cek_result['ket'])) ?></span>
                </div>

                <?php if ($cek_result['foto']): ?>
                <div style="margin-top:12px">
                    <img src="uploads/<?= htmlspecialchars($cek_result['foto']) ?>"
                         style="max-height:160px;border-radius:8px;object-fit:cover;cursor:pointer"
                         onclick="window.open(this.src,'_blank')">
                </div>
                <?php endif; ?>

                <?php if ($cek_result['feedback']): ?>
                <div class="feedback-box">
                    <div class="fb-label">💬 Tanggapan Pihak Sekolah</div>
                    <?= nl2br(htmlspecialchars($cek_result['feedback'])) ?>
                    <?php if ($cek_result['tgl_update']): ?>
                    <div style="font-size:11px;color:var(--gray-400);margin-top:8px">
                        Diperbarui: <?= formatTanggal($cek_result['tgl_update']) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                <div class="alert alert-info" style="margin-top:12px;margin-bottom:0">
                    <i class="fa fa-clock"></i>
                    Belum ada tanggapan dari pihak sekolah. Harap bersabar.
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<footer class="site-footer">
    &copy; <?= date('Y') ?> Aplikasi Pengaduan Sarana Sekolah
</footer>

<script>
function previewFoto(input) {
    const preview = document.getElementById('fotoPreview');
    const area    = document.getElementById('uploadArea');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
            area.style.borderColor = 'var(--success)';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Drag & drop styling
const area = document.getElementById('uploadArea');
if (area) {
    area.addEventListener('dragover',  e => { e.preventDefault(); area.classList.add('drag'); });
    area.addEventListener('dragleave', () => area.classList.remove('drag'));
    area.addEventListener('drop',      e => { e.preventDefault(); area.classList.remove('drag'); });
}

// Loading state
const form = document.getElementById('formPengaduan');
if (form) {
    form.addEventListener('submit', () => {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mengirim...';
    });
}
</script>
</body>
</html>