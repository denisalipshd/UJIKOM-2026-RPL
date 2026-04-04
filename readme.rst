# Sistem Informasi Perpustakaan

Sistem informasi perpustakaan berbasis web untuk mengelola koleksi buku, data anggota, dan transaksi peminjaman secara digital.

## 🚀 Fitur Utama
* **Autentikasi Multi-level:** Login terpisah untuk Admin dan Anggota.
* **Manajemen Buku:** CRUD (Create, Read, Update, Delete) buku disertai unggah cover.
* **Manajemen Anggota:** CRUD (Create, Read, Update, Delete) data anggota.
* **Manajemen Transaksi Peminjaman:**
    * **Tambah Peminjaman:** Mencatat transaksi baru saat anggota meminjam buku.
    * **Pengembalian Buku:** Mengelola data transaksi yang telah selesai (buku kembali) untuk memperbarui status buku dan transaksi secara otomatis.
    * **Hapus Transaksi:** Menghapus data riwayat peminjaman jika terjadi kesalahan input atau pembersihan data lama.
* **Pencarian Responsif:** Mencari buku berdasarkan judul atau pengarang dengan tampilan Grid Card | (Anggota).
* **Sistem Peminjaman:** Pengajuan pinjam buku melalui modal box dan validasi status ketersediaan | (Anggota).
* **Security:** Proteksi URL menggunakan session pada setiap controller.

## 🛠️ Teknologi yang Digunakan
* **Framework:** CodeIgniter 3.1.x
* **Bahasa:** PHP 7.4.x
* **Database:** MySQL / MariaDB
* **Frontend:** Bootstrap 5.3, FontAwesome, Google Fonts

## 📋 Persiapan Instalasi
1.  **Clone atau Download** repository ini ke folder `htdocs` (XAMPP).
2.  **Impor Database:**
    * Buka phpMyAdmin.
    * Buat database baru bernama `perpustakaan`.
    * Impor file `.sql` yang tersedia di folder `database/`.
3.  **Konfigurasi Base URL:**
    * Buka `application/config/config.php`.
    * Ubah `$config['base_url'] = 'http://localhost/nama_project_anda/';`.
4.  **Konfigurasi Database:**
    * Buka `application/config/database.php`.
    * Sesuaikan `username` dan `password` database Anda.

## 📖 Alur Kerja Aplikasi (Workflow)

### 1. Alur Admin
* Admin login ke sistem.
* Mengelola master data buku (CRUD dan upload cover ke `./assets/img/buku/`).
* Mengelola status ketersediaan buku.
* Mengelola data anggota (CRUD).
* Mengelola transaksi peminjaman (Tambah, Validasi Pengembalian, Hapus Transaksi).

### 2. Alur Anggota
* Anggota login menggunakan akun yang sudah terdaftar.
* Melihat koleksi buku yang dipinjam dan riwayat peminjaman pada Dashboard Anggota.
* Melakukan pencarian buku pada halaman pencarian.
* Klik tombol **"Pinjam Buku"**, mengisi tanggal pinjam & kembali di Modal, lalu kirim permintaan.



## 📂 Struktur Folder & Arsitektur
Daftar file utama yang mengelola logika bisnis aplikasi:

### 1. Controllers (`application/controllers/`)
* **`Login.php`** - Menangani proses autentikasi (Login & Logout) untuk Admin dan Anggota.
* **`Admin.php`** - Menangani tampilan Dashboard utama Admin.
* **`Buku.php`** - Logika CRUD Buku (Tambah, Edit, Hapus) dan fungsi unggah cover buku.
* **`Anggota.php`** - Manajemen data pengguna (Anggota), aktivasi akun, dan hapus data anggota.
* **`Transaksi.php`** - Logika sirkulasi perpustakaan (Input peminjaman, update status kembali/selesai, dan hapus riwayat).
* **`Das_anggota.php`** - Dashboard khusus Anggota untuk melihat koleksi dan melakukan pencarian buku.

### 2. Models (`application/models/`)
* **`M_login.php`** - Query verifikasi akun ke tabel admin dan anggota.
* **`M_buku.php`** - Query manipulasi data tabel buku.
* **`M_anggota.php`** - Query manipulasi data tabel anggota.
* **`M_transaksi.php`** - Query untuk mencatat peminjaman dan relasi antar tabel (Join buku & anggota).

### 3. Views (`application/views/`)
* **`admin/`** - Kumpulan interface untuk halaman kelola data (Dashboard, Buku, Anggota, Transaksi).
* **`admin/layout/`** - Komponen template yang digunakan berulang (Header, Footer, Navbar).
* **`v_das_anggota.php`** - Interface untuk halaman depan anggota.
* **`v_cari_buku.php`** - Interface untuk halaman anggota pencarian buku.
* **`v_profil_anggota.php`** - Interface untuk halaman profil anggota.
* **`navbar_anggota.php`** - Komponen navigasi untuk halaman anggota.

## 🔐 Akun Demo
* **Admin:** username: `admin` | password: `admin0101`
* **Anggota:** username: `anggota` | password: `anggota0101`