# 📚 Praktikum BAB XIV: PHP Database (CRUD Mahasiswa)

Aplikasi web berbasis **PHP + MySQL** untuk pendataan mahasiswa, dilengkapi fitur CRUD, login/register, upload foto, pencarian, dan pagination.

---

## 🗂️ Struktur Folder

```
praktikum_crud/
├── config.php        → Koneksi database & fungsi global
├── index.php         → Halaman utama + Search + Pagination
├── tambah.php        → Form tambah data + upload foto
├── edit.php          → Form edit data + ganti foto
├── hapus.php         → Proses hapus data + foto
├── detail.php        → Halaman detail data mahasiswa
├── login.php         → Halaman login
├── register.php      → Halaman registrasi
├── logout.php        → Proses logout
├── database.sql      → Script SQL untuk membuat database & tabel
└── uploads/
    └── mahasiswa/    → Folder penyimpanan foto mahasiswa
```

---

## ⚙️ Cara Instalasi

### 1. Persiapan
Pastikan sudah menginstall **XAMPP** dengan PHP >= 7.4 dan MySQL.

### 2. Letakkan File Proyek
Salin folder `praktikum_crud` ke dalam direktori:
```
C:/xampp/htdocs/praktikum_crud/
```

### 3. Import Database
1. Buka `http://localhost/phpmyadmin`
2. Klik **New** → buat database bernama `praktikum_crud` → klik **Create**
3. Pilih tab **Import** → pilih file `database.sql` → klik **Go**

### 4. Sesuaikan Konfigurasi
Buka `config.php`, sesuaikan jika perlu:
```php
$host     = "sql309.infinityfree.com";
$username = "if0_42072768";
$password = "Kemahasiswaan12";
$database = "if0_42072768_praktikum_crud"; 

```

### 5. Buat Folder Upload
Pastikan folder ini sudah ada:
```
C:/xampp/htdocs/praktikum_crud/uploads/mahasiswa/
```
Jika belum ada, buat manual lewat File Explorer.

### 6. Jalankan Aplikasi
Buka browser dan akses:
```
http://kemahasiswaan.infinityfreeapp.com/praktikum_crud/index.php
```

---

## 🔐 Akun Default

| Username | Password  |
|----------|-----------|
| if0_42072768    |  Kemahasiswaan12 |

---

## ✨ Fitur Aplikasi

| Fitur | Keterangan |
|-------|------------|
| **Login & Register** | Autentikasi dengan session dan password hash bcrypt |
| **Tambah Data** | Input data mahasiswa baru beserta foto profil (opsional) |
| **Detail Data** | Lihat lengkap semua informasi mahasiswa beserta foto besar |
| **Edit Data** | Ubah data mahasiswa, ganti atau hapus foto |
| **Hapus Data** | Hapus data dari database + file foto ikut terhapus otomatis |
| **Search** | Cari data berdasarkan NIM, nama, jurusan, atau email |
| **Pagination** | Data ditampilkan 5 per halaman dengan navigasi First/Prev/Next/Last |
| **Upload Foto** | Format JPG/JPEG/PNG/GIF, maksimal 5MB |
| **Flash Message** | Notifikasi sukses/gagal setelah setiap aksi |

---

## 🛡️ Keamanan yang Diterapkan

- **Password hashing** — disimpan dalam bentuk hash bcrypt via `password_hash()` dan diverifikasi dengan `password_verify()`
- **SQL Injection prevention** — semua input di-escape menggunakan `mysqli_real_escape_string()`
- **XSS protection** — semua output ditampilkan menggunakan `htmlspecialchars()`
- **Session management** — halaman yang butuh login dilindungi dengan `requireLogin()`
- **Generic error message** — pesan error login tidak membedakan username/password salah (mencegah user enumeration)

---

## 📋 Tabel Database

### Tabel `mahasiswa`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT AUTO_INCREMENT | Primary key |
| nim | VARCHAR(20) | NIM mahasiswa (unik) |
| nama | VARCHAR(100) | Nama lengkap |
| jurusan | VARCHAR(100) | Program studi |
| email | VARCHAR(100) | Alamat email |
| alamat | TEXT | Alamat tinggal |
| foto | VARCHAR(255) | Nama file foto (nullable) |
| created_at | TIMESTAMP | Waktu data dibuat |

### Tabel `users`
| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT AUTO_INCREMENT | Primary key |
| username | VARCHAR(50) | Username (unik) |
| email | VARCHAR(100) | Email (unik) |
| password | VARCHAR(255) | Password ter-hash |
| full_name | VARCHAR(100) | Nama lengkap |
| created_at | TIMESTAMP | Waktu akun dibuat |

---

## 🧪 Checklist Pengujian

- [ ] Akses `index.php` tanpa login → redirect ke `login.php`
- [ ] Register akun baru → berhasil login
- [ ] Login dengan password salah → muncul pesan error
- [ ] Login dengan akun benar → masuk ke `index.php`
- [ ] Tambah data mahasiswa dengan foto → data & foto tersimpan
- [ ] Tambah data tanpa foto → kolom foto menampilkan No Photo
- [ ] Klik tombol Detail → halaman detail terbuka dengan info lengkap
- [ ] Cari data menggunakan kotak search → hasil sesuai
- [ ] Tambah >5 data → pagination muncul dan navigasi berfungsi
- [ ] Edit data & ganti foto → data terupdate, foto lama terhapus
- [ ] Hapus data → data terhapus, foto ikut terhapus dari folder
- [ ] Klik logout → session terhapus, kembali ke `login.php`

---

## 📝 Catatan

- Folder `uploads/mahasiswa/` harus ada sebelum upload foto dilakukan.
- File foto disimpan dengan nama unik (`uniqid()`) untuk menghindari konflik nama file.