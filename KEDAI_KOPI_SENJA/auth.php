<?php
function sudah_login() {
    return !empty($_SESSION["user_id"]);
}
function wajib_login() {
    if (!sudah_login()) {
        header("Location: login.php");
        exit;
    }
}
function peran() {
    return $_SESSION["role"] ?? "";
}
function boleh($izin) {
    $hak = array(
        "owner" => array("dashboard","menu","transaksi","riwayat","laporan","pengguna"),
        "admin" => array("menu"),
        "kasir" => array("transaksi","nota")
    );
    return in_array($izin, $hak[peran()] ?? array(), true);
}
function wajib_akses($izin) {
    wajib_login();
    if (!boleh($izin)) {
        http_response_code(403);
        die("<div style='font-family:Arial;padding:40px'><h2>Akses ditolak</h2><p>Akun Anda tidak memiliki izin untuk membuka halaman ini.</p><a href='index.php'>Kembali</a></div>");
    }
}
