# 📦 POS Peminjaman Barang (Tugas Bu Sarah)

Aplikasi Web **Point of Sale (POS) & Sistem Peminjaman Barang** modern berbasis web yang dibangun dengan framework **Laravel 11** dan dibalut dengan desain antarmuka **Premium Dark-Themed UI** menggunakan **Tailwind CSS**. Aplikasi ini memisahkan hak akses antara **Pengunjung (Visitor)** dan **Karyawan (Admin)** untuk mengelola siklus peminjaman barang secara efisien dan elegan.

---

## ✨ Fitur Utama

### 👥 Sistem Autentikasi & Multi-User
- **Registrasi & Login Terpadu**: Form pendaftaran dengan opsi pemilihan peran (**Pengunjung** atau **Karyawan**).
- **Proteksi Rute Keamanan**: Middleware kustom (`RoleMiddleware`) untuk memastikan akses dashboard yang tepat.
- **Navbar Interaktif**: Menampilkan nama pengguna yang sedang masuk lengkap dengan badge peran dan tombol logout yang aman.

### 🎒 Dashboard Pengunjung (Visitor)
- **Katalog Barang Real-time**: Menampilkan daftar barang yang tersedia beserta status stoknya.
- **Form Peminjaman Cepat**: Proses peminjaman dengan penentuan jumlah barang yang ingin dipinjam dengan validasi stok instan.
- **Riwayat Peminjaman Pribadi**: Menampilkan daftar barang yang sedang dipinjam atau sudah dikembalikan lengkap dengan tombol pengembalian instan.

### 👔 Dashboard Karyawan (Admin)
- **Manajemen Inventaris (CRUD)**:
  - Tambah barang baru beserta nama, stok, dan deskripsinya.
  - *Quick Restock*: Tambah stok barang dengan satu tombol cepat.
  - Hapus barang dari daftar inventaris.
- **Laporan Bulanan Komprehensif**:
  - Rekapitulasi bulanan transaksi peminjaman barang secara dinamis.
  - Statistik cepat: Total Peminjaman Aktif, Barang Terpopuler, dan Total Pengunjung Terdaftar.

---

## 🚀 Panduan Instalasi & Penggunaan

### 📋 Prasyarat
- PHP >= 8.2
- Composer
- Node.js & NPM
- XAMPP / Laragon (MySQL atau SQLite)

### 🛠️ Langkah-langkah Memulai

1. **Clone Repository & Masuk ke Direktori**
   ```bash
   git clone https://github.com/Rhaka282/POS-TUGAS-BU-SARAH.git
   cd POS-TUGAS-BU-SARAH
   ```

2. **Instalasi Dependensi Backend & Frontend**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**
   Salin berkas `.env.example` ke `.env` dan sesuaikan koneksi database Anda.
   ```bash
   copy .env.example .env
   ```

4. **Generate App Key**
   ```bash
   php artisan key:generate
   ```

5. **Migrasi Database & Seeding**
   ```bash
   php artisan migrate --seed
   ```

6. **Kompilasi Aset Frontend**
   ```bash
   npm run dev
   ```

7. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui browser di alamat [http://127.0.0.1:8000](http://127.0.0.1:8000).

---

## 🎨 Teknologi yang Digunakan
- **Backend**: Laravel 11.x (PHP 8.2+)
- **Frontend Styling**: Tailwind CSS & Blade Templating
- **Database**: MySQL / SQLite
- **Aset & Ikon**: Font Awesome / Heroicons

---
*Dibuat untuk memenuhi Tugas POS Ibu Sarah.*
