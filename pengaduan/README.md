# Aplikasi Pengaduan Sarana Sekolah
## Dokumentasi Proyek

---

## Deskripsi Program

Aplikasi berbasis web untuk mengelola pengaduan dan aspirasi siswa terkait sarana dan prasarana sekolah. Dibangun menggunakan PHP native + MySQL.

---

## Struktur Folder

```
pengaduan/
├── index.php               ← Halaman login (Admin & Siswa)
├── logout.php              ← Proses logout
├── database.sql            ← Script import database
├── config/
│   └── koneksi.php         ← Konfigurasi & helper functions
├── assets/
│   └── css/
│       └── style.css       ← Stylesheet utama
├── pages/
│   ├── layout/
│   │   ├── header.php      ← Header & sidebar layout
│   │   └── footer.php      ← Footer layout
│   ├── admin/
│   │   ├── dashboard.php   ← Dashboard admin (statistik)
│   │   ├── aspirasi.php    ← Kelola aspirasi (list + detail + update)
│   │   ├── kategori.php    ← CRUD kategori
│   │   └── siswa.php       ← Kelola data siswa
│   └── siswa/
│       ├── dashboard.php   ← Beranda siswa
│       ├── form_aspirasi.php ← Form input aspirasi
│       └── histori.php     ← Riwayat aspirasi siswa
└── uploads/                ← Folder foto upload (auto-create)
```

---

## Struktur Database (ERD)

```
admin          siswa          kategori
─────────      ────────────   ────────────
id_admin  ←┐  nis (PK)  ←──┐  id_kategori (PK)
username   │  nama_siswa    │  ket_kategori
password   │  kelas         │
           │  password      │
           │                │
      input_aspirasi        │
      ─────────────         │
      id_pelaporan (PK)     │
      nis ──────────────────┘
      id_kategori ──────────┘
      lokasi
      ket
      foto
           │
           ▼
        aspirasi
        ────────────
        id_aspirasi (PK)
        id_pelaporan (FK)
        status (Menunggu/Proses/Selesai)
        id_kategori (FK)
        feedback
```

---

## Fitur Aplikasi

### 👔 Admin
- Dashboard dengan statistik (total, menunggu, proses, selesai)
- Grafik aspirasi per kategori
- Kelola aspirasi: filter by status/kategori/kelas/search, pagination
- Update status & berikan umpan balik per aspirasi
- CRUD Kategori sarana
- Kelola data siswa (tambah, reset password, hapus)

### 🎒 Siswa
- Login menggunakan NIS + password
- Dashboard pribadi dengan statistik aspirasi sendiri
- Form aspirasi: pilih kategori, lokasi, deskripsi, upload foto
- Riwayat aspirasi dengan filter status/kategori
- Melihat umpan balik dari admin

---

## Instalasi

### Persyaratan
- PHP >= 7.4
- MySQL >= 5.7
- Web server (Apache/Nginx) atau XAMPP/Laragon

### Langkah

1. **Copy folder** `pengaduan/` ke `htdocs/` (XAMPP) atau `www/` (Laragon)

2. **Import database**:
   - Buka phpMyAdmin
   - Buat database baru: `db_pengaduan_sekolah`
   - Import file `database.sql`

3. **Konfigurasi koneksi** di `config/koneksi.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');     // sesuaikan
   define('DB_PASS', '');         // sesuaikan
   define('DB_NAME', 'db_pengaduan_sekolah');
   ```

4. **Buka browser**: `http://localhost/pengaduan`

---

## Akun Default

| Role  | Username/NIS | Password  |
|-------|-------------|-----------|
| Admin | admin       | admin123  |
| Siswa | 1234567890  | siswa123  |
| Siswa | 1234567891  | siswa123  |
| Siswa | 1234567892  | siswa123  |

---

## Dokumentasi Fungsi/Prosedur

### `config/koneksi.php`

| Fungsi | Keterangan |
|--------|-----------|
| `isLoggedIn()` | Cek apakah user sudah login |
| `isAdmin()` | Cek apakah role adalah admin |
| `isSiswa()` | Cek apakah role adalah siswa |
| `requireLogin($role)` | Paksa login, redirect jika belum |
| `sanitize($data)` | Bersihkan input dari XSS |
| `formatTanggal($date)` | Format tanggal ke Bahasa Indonesia |
| `badgeStatus($status)` | Render HTML badge status berwarna |

---

## Keamanan

- Password di-hash menggunakan `password_hash()` (bcrypt)
- Input disanitasi dengan `htmlspecialchars()` + `strip_tags()`
- Query menggunakan **Prepared Statements** (mencegah SQL Injection)
- Session-based authentication dengan role checking
- File upload divalidasi tipe dan ukuran

---

## Pengujian (Testing)

### Skenario Admin
| No | Aksi | Expected |
|----|------|---------|
| 1 | Login admin valid | Redirect ke dashboard admin |
| 2 | Login admin salah | Pesan error |
| 3 | Lihat daftar aspirasi | Tabel aspirasi tampil |
| 4 | Filter by status | Data terfilter |
| 5 | Update status aspirasi | Status berubah |
| 6 | Tambah feedback | Feedback tersimpan |
| 7 | Tambah kategori baru | Kategori muncul di list |
| 8 | Hapus kategori (tanpa aspirasi) | Berhasil dihapus |
| 9 | Tambah data siswa | Siswa muncul di tabel |
| 10 | Reset password siswa | Password menjadi siswa123 |

### Skenario Siswa
| No | Aksi | Expected |
|----|------|---------|
| 1 | Login siswa valid | Redirect ke dashboard siswa |
| 2 | Login NIS salah | Pesan error |
| 3 | Submit form aspirasi lengkap | Aspirasi tersimpan |
| 4 | Submit form tanpa kategori | Validasi error |
| 5 | Upload foto > 3MB | Pesan error ukuran |
| 6 | Lihat riwayat | Hanya aspirasi milik sendiri |
| 7 | Filter by status | Data terfilter |
| 8 | Lihat feedback admin | Tampil di riwayat |

---

*Dibuat sebagai tugas praktik kelas XII — Pengembangan Aplikasi Pengaduan Sarana Sekolah*
