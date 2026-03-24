# 🏥 KlinikCare - Sistem Manajemen Klinik v1.0

Aplikasi berbasis Web untuk manajemen antrian, data pasien, dan rekam medis digital.

## 🚀 Fitur Utama
- **Multi-Role Access**: Admin, Dokter, dan Pasien.
- **Antrian Dinamis**: Pengambilan nomor antrian real-time.
- **Rekam Medis**: Pencatatan diagnosa dan resep oleh dokter.
- **Laporan Administratif**: Riwayat kunjungan pasien yang terorganisir.

## 🛠️ Instruksi Instalasi & Konfigurasi

### 1. Persyaratan Sistem
- XAMPP (PHP 7.4 atau lebih tinggi)
- Web Browser (Chrome/Edge)

### 2. Konfigurasi Database
1. Buka **phpMyAdmin** (`localhost/phpmyadmin`).
2. Buat database baru dengan nama `klinik-app_db`.
3. Pilih menu **Import**, lalu pilih file `database.sql` yang ada di root folder ini.
4. Sesuaikan konfigurasi di `config/Database.php` jika port MySQL Anda bukan `3306`.

### 3. Cara Menjalankan Aplikasi
1. Pindahkan folder `klinik-app` ke dalam folder `C:/xampp/htdocs/`.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Akses aplikasi melalui browser di alamat: `http://localhost/klinik-app/login.php`.

## 📂 Dokumentasi
Laporan teknis lengkap (10+ halaman) tersedia dalam file `Alifvia Putri Dewani_H1D024131_CPMK 1_PEMWEB 2.pdf` di repositori ini.