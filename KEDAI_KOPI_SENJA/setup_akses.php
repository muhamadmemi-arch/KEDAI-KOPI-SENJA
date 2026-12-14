<?php
require "koneksi.php";
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nama VARCHAR(100) NOT NULL,
 username VARCHAR(50) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('owner','admin','kasir') NOT NULL,
 aktif TINYINT(1) NOT NULL DEFAULT 1,
 dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB");
$jumlahAkun = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
if ($jumlahAkun > 0) {
    http_response_code(409);
    exit("Setup sudah pernah dijalankan karena akun pengguna sudah tersedia. Hapus file setup_akses.php dari server dan gunakan halaman login.");
}

$kolomMenu = $pdo->query("SHOW COLUMNS FROM menu LIKE 'gambar'")->fetch();
if (!$kolomMenu) $pdo->exec("ALTER TABLE menu ADD gambar VARCHAR(255) NULL AFTER nama_menu");
$kolomUser = $pdo->query("SHOW COLUMNS FROM transaksi LIKE 'user_id'")->fetch();
if (!$kolomUser) $pdo->exec("ALTER TABLE transaksi ADD user_id INT NULL AFTER id");
$kolomPayment = $pdo->query("SHOW COLUMNS FROM transaksi LIKE 'payment_method'")->fetch();
if (!$kolomPayment) $pdo->exec("ALTER TABLE transaksi ADD payment_method VARCHAR(20) NOT NULL DEFAULT 'Tunai'");
$kolomDiskon = $pdo->query("SHOW COLUMNS FROM transaksi LIKE 'diskon'")->fetch();
if (!$kolomDiskon) $pdo->exec("ALTER TABLE transaksi ADD diskon INT NOT NULL DEFAULT 0");
$namaPemilik = "MUHAMAD MEMI";

// Buat akun awal satu kali. Password disimpan dalam bentuk hash.
$ins = $pdo->prepare("
    INSERT INTO users (nama, username, password, role, aktif)
    VALUES (?, ?, ?, ?, 1)
");

$akun = array(
    array($namaPemilik, "owner", password_hash("owner123", PASSWORD_DEFAULT), "owner"),
    array($namaPemilik, "admin", password_hash("admin123", PASSWORD_DEFAULT), "admin"),
    array($namaPemilik, "kasir", password_hash("kasir123", PASSWORD_DEFAULT), "kasir")
);

foreach ($akun as $a) {
    $ins->execute($a);
}

// Setup hanya menyiapkan akun dan struktur database. Katalog tidak ditambahkan ulang.

$folder = __DIR__ . "/uploads/menu";
if (!is_dir($folder)) mkdir($folder,0775,true);
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Setup Akses</title><link rel="stylesheet" href="style.css"></head>
<body class="login-page"><section class="login-card setup-card"><div class="login-brand"><span>✓</span><h1>SETUP SELESAI</h1></div>
<p>Struktur login, hak akses, pencatatan kasir, metode pembayaran, diskon, dan kolom gambar menu sudah disiapkan.</p>
<h3>Akun awal</h3><p><b>Nama Owner, Admin, dan Kasir:</b> MUHAMAD MEMI</p><p><b>NPM:</b> 2024804044</p><p>Katalog menu mengikuti isi database yang sudah diimpor.</p><p><b>Owner:</b> owner / owner123</p><p><b>Admin:</b> admin / admin123</p><p><b>Kasir:</b> kasir / kasir123</p>
<p class="login-error">PENTING: segera hapus file setup_akses.php dari folder project setelah setup, lalu ubah password akun awal sebelum digunakan.</p>
<a class="btn btn-primary" href="login.php">Ke halaman login</a></section></body></html>
