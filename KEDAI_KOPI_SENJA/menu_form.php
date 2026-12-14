<?php
require "koneksi.php";
require "auth.php";
function fotoMenu($item) {
    $nama = strtolower(trim((string)($item["nama_menu"] ?? "")));
    $folder = "assets/menu/";

    /* Cocokkan nama yang paling spesifik terlebih dahulu. */
    $map = array(
        "chicken katsu" => "chicken_katsu_rice_real.jpg",
        "chicken wings" => "chicken_wings_real.jpg",
        "kentang wedges" => "kentang_goreng_real.jpg",
        "kentang goreng" => "kentang_goreng_real.jpg",
        "french fries" => "kentang_goreng_real.jpg",
        "mac & cheese" => "grilled_cheese.jpg",
        "grilled cheese" => "grilled_cheese.jpg",
        "mie rebus" => "indomie_kuah_susu_real.jpg",
        "mie nyemek" => "indomie_kuah_susu_real.jpg",
        "mie goreng" => "indomie_kuah_susu_real.jpg",
        "indomie" => "indomie_kuah_susu_real.jpg",
        "dimsum" => "dimsum_real.jpg",
        "cireng" => "cireng_real.jpg",
        "brownies" => "brownies.jpg",
        "cinnamon roll" => "cinnamon_roll.jpg",
        "croissant" => "croissant.jpg",
        "kopi susu gula aren" => "kopi_susu_gula_aren.jpg",
        "kopi senja" => "kopi_senja.jpg",
        "caramel" => "caramel_macchiato.jpg",
        "matcha" => "matcha_latte.jpg",
        "americano" => "americano.jpg",
        "espresso" => "espresso.jpg",
        "cappuccino" => "cappuccino.jpg",
        "cold brew" => "cold_brew.jpg",
        "flat white" => "cafe_latte.jpg",
        "piccolo" => "cappuccino.jpg",
        "latte" => "cafe_latte.jpg",
        "chocolate" => "chocolate.jpg",
        "cokelat" => "chocolate.jpg",
        "lemon" => "lemon_tea.jpg",
        "tea" => "lemon_tea.jpg",
        "teh" => "es_teh_real.jpg",
        "jeruk" => "es_jeruk_real.jpg",
        "roti bakar" => "grilled_cheese.jpg",
        "roti maryam" => "grilled_cheese.jpg",
        "toast" => "grilled_cheese.jpg",
        "waffle" => "cinnamon_roll.jpg",
        "pancake" => "cinnamon_roll.jpg",
        "donut" => "cinnamon_roll.jpg",
        "pisang" => "brownies.jpg",
        "strawberry" => "chocolate.jpg",
        "mocha" => "cokelat_mocha.jpg",
        "sosis" => "chicken_wings_real.jpg",
        "nugget" => "chicken_katsu_rice_real.jpg"
    );

    uksort($map, function($a, $b) {
        return strlen($b) - strlen($a);
    });

    foreach ($map as $kata => $file) {
        if (strpos($nama, $kata) !== false) {
            $path = $folder . $file;
            if (is_file(__DIR__ . "/" . $path)) {
                return $path;
            }
        }
    }

    /* Pakai gambar dari database hanya jika file benar-benar tersedia
       dan bukan ilustrasi SVG lama untuk produk mie/kentang. */
    $path = trim((string)($item["gambar"] ?? ""));
    if ($path !== "" && is_file(__DIR__ . "/" . $path)) {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($ext !== "svg") {
            return $path;
        }
    }

    return "";
}
wajib_akses("menu");
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$m = array("nama_menu"=>"", "kategori"=>"Kopi", "harga"=>"", "stok"=>"","gambar"=>"");
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM menu WHERE id=?");
    $stmt->execute(array($id)); $hasil = $stmt->fetch();
    if (!$hasil) die("Data menu tidak ditemukan.");
    $m = $hasil;
}
require "header.php";
?>
<section class="catalog-head compact"><div><span class="eyebrow">THE SENJA COLLECTION</span><h1><?php echo $id ? "Edit your product." : "Add something <em>delicious.</em>"; ?></h1><p>Atur nama, kategori, harga, stok, dan foto produk.</p></div></section>
<form method="post" action="menu_simpan.php" enctype="multipart/form-data" class="form-card">
<input type="hidden" name="id" value="<?php echo $id; ?>"><section class="form-grid">
<label>Nama Menu<input type="text" name="nama_menu" maxlength="100" required value="<?php echo aman($m["nama_menu"]); ?>" placeholder="Contoh: Kopi Senja"></label>
<label>Kategori<select name="kategori"><option value="Kopi" <?php if($m["kategori"]=="Kopi") echo "selected"; ?>>Kopi</option><option value="Non-Kopi" <?php if($m["kategori"]=="Non-Kopi") echo "selected"; ?>>Non-Kopi</option><option value="Makanan" <?php if($m["kategori"]=="Makanan") echo "selected"; ?>>Makanan</option></select></label>
<label>Harga (Rp)<input type="number" name="harga" min="0" required value="<?php echo aman($m["harga"]); ?>"></label>
<label>Stok<input type="number" name="stok" min="0" required value="<?php echo aman($m["stok"]); ?>"></label>
<label class="full-field">Gambar Menu <small>Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small><input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"></label>
<?php $fotoSaatIni = fotoMenu($m); ?><figure class="current-image"><img src="<?php echo aman($fotoSaatIni); ?>" alt="Foto <?php echo aman($m["nama_menu"] ?: "menu"); ?>"><span>Pratinjau foto menu</span></figure>
</section><footer class="form-actions"><button type="submit" class="btn btn-primary">Simpan Menu</button><a class="btn btn-light" href="menu.php">Batal</a></footer></form>
<?php require "footer.php"; ?>
