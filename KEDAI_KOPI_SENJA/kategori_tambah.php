<?php
require "koneksi.php";
require "auth.php";

wajib_akses("menu");

$halamanAktif = "kategori.php";

require "header.php";
?>

<style>
.form-kategori {
    max-width: 650px;
    padding: 25px;
    background: #10382c;
    border: 1px solid rgba(255,255,255,.10);
    border-radius: 16px;
    color: #f5f5ed;
}
.form-kategori h2 {
    margin: 0 0 8px;
}
.form-kategori p {
    color: #b9cfc2;
    margin-bottom: 22px;
}
.form-kategori label {
    display: block;
    margin-bottom: 8px;
    color: #b7ef61;
    font-size: 13px;
}
.form-kategori input {
    width: 100%;
    box-sizing: border-box;
    padding: 13px 15px;
    border-radius: 9px;
    border: 1px solid #35634f;
    background: #08271e;
    color: #fff;
    outline: none;
    margin-bottom: 18px;
}
.form-kategori button,
.form-kategori a {
    display: inline-block;
    padding: 11px 18px;
    border: 0;
    border-radius: 9px;
    text-decoration: none;
    cursor: pointer;
    font-weight: bold;
}
.form-kategori button {
    background: #b7ef61;
    color: #10251b;
}
.form-kategori a {
    background: #244b3c;
    color: #fff;
    margin-left: 7px;
}
</style>

<div class="form-kategori">
    <h2>Tambah Kategori Baru</h2>
    <p>Buat kategori yang dapat digunakan oleh banyak produk.</p>

    <?php if (isset($_GET["pesan"]) && $_GET["pesan"] === "sudah_ada"): ?>
        <p style="color:#ffb3a7;">Nama kategori sudah terdaftar.</p>
    <?php endif; ?>

    <form method="POST" action="kategori_simpan.php">
        <label for="nama_kategori">Nama Kategori</label>
        <input
            type="text"
            id="nama_kategori"
            name="nama_kategori"
            maxlength="100"
            placeholder="Contoh: Dessert"
            required
        >

        <button type="submit">Simpan Kategori</button>
        <a href="kategori.php">Kembali</a>
    </form>
</div>

<?php require "footer.php"; ?>
