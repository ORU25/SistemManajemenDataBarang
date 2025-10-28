# 📦 Sistem Manajemen Data Barang

Aplikasi web untuk mengelola data barang dengan fitur CRUD lengkap, pencarian, dan pagination. Dibangun menggunakan PHP dengan PDO, MySQL, Tailwind CSS, dan Flowbite untuk interface yang modern dan responsif.

---

## ✨ Fitur yang Tersedia

### CRUD Lengkap

- ➕ **Create** - Tambah data barang baru dengan validasi server-side
- 📋 **Read** - Tampilkan daftar barang dengan tabel interaktif dan pagination (5 data/halaman)
- 👁️ **Read Detail** - Lihat informasi lengkap setiap barang
- ✏️ **Update** - Edit data barang dengan form prefill otomatis
- 🗑️ **Delete** - Hapus data dengan konfirmasi modal

### Fitur Tambahan

- 🔍 **Pencarian Multi-Kolom** - Cari berdasarkan kode barang, nama, kategori, atau deskripsi
- 📄 **Pagination** - Navigasi halaman yang responsif dan user-friendly
- 🔢 **Sorting Otomatis** - Data diurutkan berdasarkan tanggal pembuatan terbaru
- 💾 **Flash Messages** - Notifikasi sukses/error untuk setiap aksi
- ⚠️ **Alert Stok** - Highlight merah otomatis untuk barang dengan stok < 10

### Keamanan

- 🔒 **SQL Injection Prevention** - PDO Prepared Statements dengan Named Placeholders
- 🛡️ **XSS Prevention** - Sanitasi semua input dengan `htmlspecialchars()`
- ✅ **Validasi Server-Side** - Validasi lengkap untuk semua form input
- 🚫 **Error Handling** - Pesan error informatif tanpa expose stack trace

---

## 💻 Kebutuhan Sistem

### Software Requirements

- **PHP** 8 atau lebih tinggi
- **MySQL** 5.7 atau lebih tinggi
- **Web Server** Apache (XAMPP/WAMP/Laragon)
- **Web Browser** Modern (Chrome, Firefox, Edge, Safari)

### PHP Extensions Required

- PDO
- PDO_MySQL
- mbstring

---

## 🚀 Cara Instalasi dan Konfigurasi

### 1. Download dan Setup Project

```bash
# Clone atau download project
# Extract ke folder htdocs XAMPP
C:\xampp\htdocs\SistemManajemenDataBarang
```

### 2. Import Database

1. Jalankan **XAMPP Control Panel**
2. Start service **Apache** dan **MySQL**
3. Buka browser dan akses: `http://localhost/phpmyadmin`
4. Klik **Import** → **Choose File** → Pilih `database.sql`
5. Klik **Go** untuk import
6. Database `sistem_manajemen_barang` akan otomatis dibuat dengan 10 data sampel

### 3. Konfigurasi Database (Opsional)

Edit file `config.php` jika perlu mengubah kredensial database:

```php
<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');     // Host database
define('DB_USER', 'root');          // Username database
define('DB_PASS', '');              // Password database (kosong untuk default XAMPP)
define('DB_NAME', 'sistem_manajemen_barang'); // Nama database
```

### 4. Jalankan Aplikasi

1. Pastikan Apache dan MySQL running di XAMPP
2. Buka browser dan akses: `http://localhost/SistemManajemenDataBarang`
3. Aplikasi siap digunakan! 🎉

---

## 📁 Struktur Folder

```
SistemManajemenDataBarang/
│
├── includes/                   # Folder untuk file include
│   ├── header.php             # Header, navbar, dan sidebar
│   └── footer.php             # Footer dan JavaScript
│
├── config.php                 # Konfigurasi database (PDO)
├── functions.php              # Helper functions (validasi, sanitasi, format)
│
├── index.php                  # Halaman utama (Read + Search + Pagination)
├── tambah.php                 # Halaman tambah barang (Create)
├── detail.php                 # Halaman detail barang (Read Detail)
├── edit.php                   # Halaman edit barang (Update)
├── hapus.php                  # Handler hapus barang (Delete)
│
├── database.sql               # File SQL untuk import database
├── README.md                  # Dokumentasi aplikasi ke PDO
└── .htaccess                  # Konfigurasi keamanan Apache
```

### Penjelasan File Penting

| File            | Deskripsi                                              |
| --------------- | ------------------------------------------------------ |
| `config.php`    | Konfigurasi koneksi database dengan PDO                |
| `functions.php` | Fungsi helper untuk validasi, sanitasi, dan formatting |
| `index.php`     | Halaman daftar barang dengan search dan pagination     |
| `tambah.php`    | Form tambah barang dengan validasi                     |
| `detail.php`    | Tampilan detail lengkap per barang                     |
| `edit.php`      | Form edit barang dengan prefill data                   |
| `hapus.php`     | Handler untuk proses delete dengan konfirmasi          |
| `database.sql`  | File SQL lengkap dengan struktur dan data sampel       |

---

## 🔧 Contoh Environment Config

### File: `config.php`

```php
<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');     // Host database server
define('DB_USER', 'root');          // Username MySQL
define('DB_PASS', '');              // Password MySQL (kosong untuk XAMPP default)
define('DB_NAME', 'sistem_manajemen_barang'); // Nama database

// Koneksi Database menggunakan PDO
function getConnection() {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Koneksi database gagal. Silakan coba lagi nanti.");
        }
    }

    return $pdo;
}

// Konstanta untuk pagination
define('ITEMS_PER_PAGE', 5);
```

### Konfigurasi untuk Production

Jika deploy ke server production, ubah:

```php
define('DB_HOST', 'your-db-host.com');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_secure_password');
define('DB_NAME', 'your_database_name');
```

---

## 📸 Screenshot Aplikasi

### 1. Halaman Daftar Barang (Index)

![Halaman Daftar Barang](/screenshots/halamanDaftarBarang.png)

**Fitur:**

- Tabel daftar barang dengan kolom lengkap
- Search box untuk pencarian multi-kolom
- Tombol tambah barang
- Action buttons (View, Edit, Delete)
- Pagination di bawah tabel
- Alert untuk stok menipis (< 10)

### 2. Halaman Tambah Barang

![Halaman Tambah Barang](/screenshots/tambahBarang.png)

**Fitur:**

- Form input dengan validasi
- Field: Kode Barang, Nama, Kategori, Harga, Stok, Deskripsi
- Validasi real-time
- Error messages untuk input tidak valid
- Tombol simpan dan batal

### 3. Halaman Detail Barang

![Halaman Detail Barang](/screenshots/detailBarang.png)

**Fitur:**

- Card informasi harga dengan icon
- Card informasi stok dengan alert
- Deskripsi barang
- Informasi waktu (Created & Updated)
- Total nilai stok
- Tombol Edit dan Hapus
- Icon melingkar sempurna dengan gradient

### 4. Halaman Edit Barang

![Halaman Edit Barang](/screenshots/editBarang.png)

**Fitur:**

- Form edit dengan data prefill otomatis
- Validasi sama seperti form tambah
- Notifikasi perubahan data
- Tombol perbarui dan batal

### 5. Modal Konfirmasi Hapus

![Modal Konfirmasi Hapus](/screenshots/modalHapus.png)

**Fitur:**

- Modal konfirmasi sebelum hapus
- Tampilkan nama barang yang akan dihapus
- Tombol Ya/Batal
- Overlay background

### 6. Fitur Pencarian

![Fitur Pencarian](/screenshots/pencarian.png)

**Fitur:**

- Pencarian multi-kolom (kode, nama, kategori, deskripsi)
- Info jumlah hasil pencarian
- Tombol hapus filter
- Pagination untuk hasil pencarian

---

## 🗃️ Struktur Database

### Tabel: `barang`

```sql
CREATE TABLE barang (
    id              INT(11) AUTO_INCREMENT PRIMARY KEY,
    kode_barang     VARCHAR(50) UNIQUE NOT NULL,
    nama_barang     VARCHAR(255) NOT NULL,
    kategori        VARCHAR(100) NOT NULL,
    harga           DECIMAL(15,2) NOT NULL,
    stok            INT(11) NOT NULL DEFAULT 0,
    deskripsi       TEXT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_kode_barang (kode_barang),
    INDEX idx_nama_barang (nama_barang),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Data Sampel

Database sudah include 10 data sampel:

- BRG001 - Laptop ASUS ROG (Elektronik)
- BRG002 - Mouse Logitech G502 (Aksesoris)
- BRG003 - Keyboard Mechanical RGB (Aksesoris)
- BRG004 - Monitor LG 27 inch (Elektronik)
- Dan 6 data lainnya...

---

## 🎯 Cara Menggunakan

### Menambah Barang Baru

1. Klik tombol **"Tambah Barang"**
2. Isi form (Kode harus format: Huruf Kapital + Angka, contoh: BRG011)
3. Klik **"Simpan Data"**
4. Notifikasi sukses akan muncul

### Mencari Barang

1. Ketik keyword di search box
2. Klik tombol **"Cari"**
3. Hasil akan ditampilkan dengan pagination

### Melihat Detail

1. Klik icon **👁️ (mata)** pada baris barang
2. Informasi lengkap akan ditampilkan
3. Tersedia tombol Edit dan Hapus

### Mengedit Barang

1. Klik icon **✏️ (edit)** pada tabel
2. Form akan terisi otomatis dengan data lama
3. Ubah data yang diperlukan
4. Klik **"Perbarui Data"**

### Menghapus Barang

1. Klik icon **🗑️ (hapus)**
2. Konfirmasi di modal
3. Klik **"Ya, Hapus"**

---

## 🔐 Validasi Input

| Field       | Aturan                                              |
| ----------- | --------------------------------------------------- |
| Kode Barang | Wajib, 3-50 karakter, hanya A-Z dan 0-9, harus unik |
| Nama Barang | Wajib, 3-255 karakter                               |
| Kategori    | Wajib, 3-100 karakter                               |
| Harga       | Wajib, angka positif                                |
| Stok        | Wajib, angka positif (integer)                      |
| Deskripsi   | Opsional, maksimal 1000 karakter                    |

---

## 🎨 Teknologi dan Library

| Kategori           | Teknologi                                   |
| ------------------ | ------------------------------------------- |
| Backend            | PHP 8                |
| Database           | MySQL 5.7+                                  |
| Frontend Framework | Tailwind CSS 3.x                            |
| UI Components      | Flowbite 2.2.0                              |
| Icons              | Font Awesome 6.5.1                          |
| Security           | PDO Prepared Statements, htmlspecialchars() |

---

## 🐛 Troubleshooting

### Database Connection Error

**Masalah:** "Koneksi database gagal"

**Solusi:**

1. Pastikan MySQL service running di XAMPP
2. Cek kredensial di `config.php`
3. Pastikan database `sistem_manajemen_barang` sudah di-import
4. Restart Apache dan MySQL

### Page Not Found (404)

**Masalah:** Halaman tidak ditemukan

**Solusi:**

1. Pastikan folder ada di `C:\xampp\htdocs\`
2. Akses dengan URL: `http://localhost/SistemManajemenDataBarang`
3. Cek case-sensitive pada nama folder

### Tampilan Tidak Rapi

**Masalah:** CSS tidak load dengan baik

**Solusi:**

1. Pastikan koneksi internet aktif (Tailwind & Flowbite menggunakan CDN)
2. Clear browser cache
3. Refresh halaman (Ctrl + F5)

### Error Saat Submit Form

**Masalah:** Validasi gagal

**Solusi:**

1. Pastikan semua field wajib diisi
2. Kode barang harus format A-Z dan 0-9 (contoh: BRG001)
3. Kode barang harus unik (tidak boleh duplikat)

---

## 👨‍💻 Developer Notes

### Fitur yang Diimplementasi

- ✅ CRUD lengkap dengan validasi server-side
- ✅ Pencarian multi-kolom dengan PDO prepared statements
- ✅ Pagination responsif (5 data per halaman)
- ✅ SQL Injection prevention dengan PDO
- ✅ XSS prevention dengan sanitasi input/output
- ✅ Error handling informatif
- ✅ UI modern dengan Tailwind CSS & Flowbite
- ✅ Responsive design untuk mobile/tablet/desktop
- ✅ Flash messages untuk feedback user
- ✅ Modal konfirmasi untuk delete

### Best Practices

- PDO dengan named placeholders untuk keamanan
- Prepared statements untuk semua query
- Sanitasi dengan `htmlspecialchars()` untuk output
- Validasi server-side untuk semua input
- Exception handling dengan try-catch
- Clean code structure dan modular functions

---

**Dibuat dengan ❤️ menggunakan PHP, MySQL, Tailwind CSS, dan Flowbite**
