
<?php
require "koneksi.php";
require "auth.php";

wajib_akses("menu");

function fotoMenu($item) {
    $path = trim((string)($item["gambar"] ?? ""));

    if ($path !== "" && is_file(__DIR__ . "/" . $path)) {
        return $path;
    }

    return "";
}

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$m = array(
    "nama_menu" => "",
    "kategori" => "",
    "harga" => "",
    "stok" => "",
    "gambar" => ""
);

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM menu WHERE id = ?");
    $stmt->execute(array($id));
    $hasil = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$hasil) {
        die("Data menu tidak ditemukan.");
    }

    $m = $hasil;
}

$daftarKategori = $pdo->query("
    SELECT nama_kategori
    FROM kategori
    ORDER BY nama_kategori ASC
")->fetchAll(PDO::FETCH_COLUMN);

if (empty($m["kategori"]) && !empty($daftarKategori)) {
    $m["kategori"] = $daftarKategori[0];
}

require "header.php";
?>

<style>
.menu-form-page {
    max-width: 1000px;
    color: #f5f5ed;
}

.menu-form-page .form-intro {
    margin-bottom: 28px;
}

.menu-form-page .form-intro span {
    color: #b7ef61;
    font-size: 12px;
    letter-spacing: 2px;
}

.menu-form-page .form-intro h1 {
    font-size: 34px;
    margin: 12px 0;
}

.menu-form-page .form-intro p {
    color: #b8cfc3;
}

.menu-form-page .form-card {
    background: #103a2e;
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 16px;
    padding: 28px;
}

.menu-form-page .form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.menu-form-page label {
    display: flex;
    flex-direction: column;
    gap: 9px;
    color: #e9f5ed;
    font-size: 14px;
}

.menu-form-page input,
.menu-form-page select {
    width: 100%;
    box-sizing: border-box;
    padding: 13px 14px;
    border: 1px solid #315c4b;
    border-radius: 9px;
    background: #08291f;
    color: #fff;
    outline: none;
}

.menu-form-page input:focus,
.menu-form-page select:focus {
    border-color: #b7ef61;
}

.menu-form-page .full-field {
    grid-column: 1 / -1;
}

.menu-form-page .current-image {
    grid-column: 1 / -1;
    margin: 0;
}

.menu-form-page .current-image img {
    display: block;
    width: 180px;
    height: 150px;
    object-fit: cover;
    border-radius: 12px;
    background: #08291f;
}

.menu-form-page .current-image span {
    display: block;
    margin-top: 8px;
    color: #b8cfc3;
    font-size: 12px;
}

.menu-form-page .form-actions {
    display: flex;
    gap: 12px;
    margin-top: 25px;
    align-items: center;
}

.menu-form-page .btn-save {
    background: #b7ef61;
    color: #102719;
    border: 0;
    border-radius: 9px;
    padding: 12px 22px;
    font-weight: bold;
    cursor: pointer;
}

.menu-form-page .btn-cancel {
    color: #d8e8dd;
    text-decoration: none;
    padding: 12px 18px;
}

@media(max-width: 650px) {
    .menu-form-page .form-grid {
        grid-template-columns: 1fr;
    }

    .menu-form-page .full-field,
    .menu-form-page .current-image {
        grid-column: auto;
    }
}
</style>

<div class="menu-form-page">

    <div class="form-intro">
        <span>THE SENJA COLLECTION</span>

        <h1>
            <?php echo $id ? "Edit your product." : "Add something delicious."; ?>
        </h1>

        <p>Atur nama, kategori, harga, stok, dan foto produk.</p>
    </div>

    <form method="post"
          action="menu_simpan.php"
          enctype="multipart/form-data"
          class="form-card">

        <input type="hidden" name="id"
               value="<?php echo $id; ?>">

        <div class="form-grid">

            <label>
                Nama Menu
                <input type="text"
                       name="nama_menu"
                       maxlength="100"
                       required
                       value="<?php echo aman($m["nama_menu"]); ?>"
                       placeholder="Contoh: Kopi Senja">
            </label>

            <label>
                Kategori
                <select name="kategori" required>
                    <?php foreach ($daftarKategori as $kat): ?>
                        <option value="<?php echo aman($kat); ?>"
                            <?php echo ($m["kategori"] == $kat) ? "selected" : ""; ?>>
                            <?php echo aman($kat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Harga (Rp)
                <input type="number"
                       name="harga"
                       min="0"
                       required
                       value="<?php echo aman($m["harga"]); ?>"
                       placeholder="Contoh: 25000">
            </label>

            <label>
                Stok
                <input type="number"
                       name="stok"
                       min="0"
                       required
                       value="<?php echo aman($m["stok"]); ?>"
                       placeholder="Contoh: 20">
            </label>

            <label class="full-field">
                Gambar Menu
                <small>Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>

                <input type="file"
                       name="gambar"
                       accept=".jpg,.jpeg,.png,.webp">
            </label>

            <?php $fotoSaatIni = fotoMenu($m); ?>

            <?php if ($fotoSaatIni !== ""): ?>
                <figure class="current-image">
                    <img src="<?php echo aman($fotoSaatIni); ?>"
                         alt="Foto menu">
                    <span>Foto menu saat ini</span>
                </figure>
            <?php endif; ?>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">
                Simpan Menu
            </button>

            <a href="menu.php" class="btn-cancel">Batal</a>
        </div>

    </form>
</div>

<?php require "footer.php"; ?>
