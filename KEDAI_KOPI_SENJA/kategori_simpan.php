<?php
require "koneksi.php";
require "auth.php";

wajib_akses("menu");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: kategori.php");
    exit;
}

$nama = trim($_POST["nama_kategori"] ?? "");

if ($nama === "") {
    header("Location: kategori.php?pesan=kosong");
    exit;
}

if (strlen($nama) > 100) {
    header("Location: kategori.php?pesan=terlalu_panjang");
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO kategori (nama_kategori)
        VALUES (?)
    ");

    $stmt->execute(array($nama));

    header("Location: kategori.php?pesan=berhasil");
    exit;

} catch (PDOException $e) {
    if ($e->getCode() == "23000") {
        header("Location: kategori.php?pesan=sudah_ada");
        exit;
    }

    die("Terjadi kesalahan saat menyimpan kategori.");
}
