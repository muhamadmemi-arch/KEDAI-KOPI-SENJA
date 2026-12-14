KEDAI KOPI SENJA - PANDUAN MENJALANKAN PROJECT

1. Pastikan XAMPP sudah terpasang dan Apache serta MySQL dalam keadaan aktif.
2. Salin folder KEDAI_KOPI_SENJA ke C:\xampp\htdocs\.
3. Buka http://localhost/phpmyadmin
4. Buat database dengan nama: kedai_kopi_senja
5. Pilih database tersebut, lalu Import file database.sql.
6. Periksa koneksi.php. Pengaturan bawaan adalah XAMPP lokal (localhost, root, password kosong).
   Jika memakai hosting, ganti host, nama database, username, dan password sesuai panel hosting.
7. Buka http://localhost/KEDAI_KOPI_SENJA/setup_akses.php satu kali untuk membuat akun awal.
8. Setelah setup berhasil, HAPUS setup_akses.php dari folder project.
9. Buka http://localhost/KEDAI_KOPI_SENJA/login.php

AKUN AWAL
Owner : owner / owner123
Admin : admin / admin123
Kasir : kasir / kasir123

Segera ganti password akun awal sebelum aplikasi dipakai sungguhan.
Jangan bagikan file koneksi.php karena berisi pengaturan akses database.

FITUR UTAMA
- Login dan hak akses Owner, Admin, dan Kasir
- Dashboard ringkasan
- Kelola menu, harga, stok, dan foto produk
- Kasir/POS, diskon, pembayaran Tunai atau pencatatan QRIS
- Pengurangan stok otomatis saat transaksi berhasil
- Nota dan cetak struk
- Riwayat transaksi dan laporan penjualan
- Kelola akun pengguna (Owner)

CATATAN
QRIS pada project ini hanya mencatat metode pembayaran. Belum terhubung ke penyedia QRIS atau pembayaran otomatis.
File database.sql berisi data contoh menu. Impor sekali ke database kosong agar tidak menggandakan data.
