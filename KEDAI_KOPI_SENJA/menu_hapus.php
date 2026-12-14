<?php
require "koneksi.php";
require "auth.php";
wajib_akses("menu");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: menu.php");
    exit;
}

$id = (int)($_POST["id"] ?? 0);

if ($id < 1) {
    $_SESSION["pesan"] = "Menu tidak valid.";
    header("Location: menu.php");
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM menu WHERE id = ?");
    $stmt->execute(array($id));

    $_SESSION["pesan"] = $stmt->rowCount()
        ? "Menu berhasil dihapus."
        : "Menu tidak ditemukan.";
} catch (PDOException $e) {
    $_SESSION["pesan"] = "Menu tidak dapat dihapus karena sudah digunakan dalam transaksi.";
}

header("Location: menu.php");
exit;
?>
