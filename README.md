# Aplikasi Penjualan Helm

Aplikasi web sederhana untuk mengelola penjualan helm menggunakan PHP dan MySQL.

## Fitur

- Kelola data helm (merek, stok, harga)
- Kelola metode pembayaran
- Rekam penjualan dan update stok otomatis
- Laporan penjualan
- Cetak struk penjualan

## Persyaratan

- PHP 7.4 atau lebih baru
- MySQL 5.7 atau lebih baru
- Web server (Apache/Nginx) atau gunakan built-in PHP server

## Instalasi

1. Clone atau download file ke direktori web server Anda (misalnya htdocs di XAMPP).

2. Pastikan MySQL server berjalan.

3. Konfigurasi koneksi database di `db.php` dan `setup.php`:
   - Ubah `$username` dan `$password` sesuai setup MySQL Anda.

4. Jalankan setup database:
   - Akses `setup.php` di browser (misalnya http://localhost/setup.php)
   - Atau import `schema.sql` manual di phpMyAdmin/command line.

5. Jalankan aplikasi:
   - Akses `index.php` di browser.
   - Atau gunakan built-in PHP server:
     ```bash
     php -S localhost:8000
     ```
     Kemudian akses http://localhost:8000

## Penggunaan

- **Beranda**: Lihat statistik cepat
- **Kelola Helm**: Tambah, edit, hapus data helm
- **Penjualan**: Rekam penjualan baru, lihat riwayat
- **Metode Pembayaran**: Kelola metode pembayaran
- **Laporan**: Lihat ringkasan penjualan

## Catatan

- Pastikan MySQL server berjalan.
- Untuk fitur cetak, gunakan browser yang mendukung window.print().
- Aplikasi ini untuk tujuan demonstrasi, tambahkan validasi dan keamanan sesuai kebutuhan produksi.
