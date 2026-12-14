<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once "auth.php";

// Pintu masuk utama: arahkan setiap peran ke halaman yang memang boleh dibuka.
if (empty($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
$roleAwal = strtolower(trim((string)($_SESSION["role"] ?? "")));
if ($roleAwal === "admin") {
    header("Location: menu.php");
    exit;
}
if ($roleAwal === "kasir") {
    header("Location: transaksi.php");
    exit;
}
if ($roleAwal !== "owner") {
    $_SESSION = array();
    session_destroy();
    header("Location: login.php");
    exit;
}
require "koneksi.php";
wajib_akses("dashboard");
require "header.php";
$jumlah_menu=$pdo->query("SELECT COUNT(DISTINCT LOWER(TRIM(nama_menu))) FROM menu")->fetchColumn();
$jumlah_transaksi=$pdo->query("SELECT COUNT(*) FROM transaksi")->fetchColumn();
$omzet=$pdo->query("SELECT COALESCE(SUM(total_bayar),0) FROM transaksi")->fetchColumn();
$stok=$pdo->query("SELECT COALESCE(SUM(stok),0) FROM menu")->fetchColumn();
$menuFavorit=$pdo->query("
    SELECT m.nama_menu,m.gambar,m.harga,m.kategori
    FROM menu m
    INNER JOIN (
        SELECT MIN(id) AS id
        FROM menu
        GROUP BY LOWER(TRIM(nama_menu))
    ) unik ON unik.id = m.id
    ORDER BY m.id ASC
    LIMIT 3
")->fetchAll();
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
function fotoDashboard($item) { return fotoMenu($item); }
?>
<section class="signature-welcome">
 <header class="signature-welcome-copy"><span class="eyebrow">THE DAILY BREW / EST. 2024</span>
 <h1>Every cup has<br>a <em>little story.</em></h1>
 <p>Selamat datang di ruang kendali Kedai Kopi Senja. Kelola pengalaman pelanggan dari satu tempat.</p>
 <nav class="welcome-actions"><a class="button-light" href="transaksi.php">Mulai transaksi <b>↗</b></a><span>BREWED WITH CHARACTER</span></nav></header>
 <figure class="signature-welcome-photo"><img src="assets/coffee-hero.jpg" alt="Kopi susu dingin dengan biji kopi"><figcaption class="photo-note"><small>SIGNATURE DRINK</small><strong>Kopi Susu Senja</strong><span>Rich · Smooth · Memorable</span></figcaption></figure>
 <div class="welcome-index">01 <span>—</span> 04</div>
</section>
<section class="signature-stats">
 <article><span>01 / CATALOG</span><strong><?php echo number_format((int)$jumlah_menu); ?></strong><small>Produk terdaftar</small><i>↗</i></article>
 <article><span>02 / ORDERS</span><strong><?php echo number_format((int)$jumlah_transaksi); ?></strong><small>Total transaksi</small><i>↗</i></article>
 <article class="stat-revenue"><span>03 / REVENUE</span><strong><?php echo rupiah($omzet); ?></strong><small>Akumulasi penjualan</small><i>↗</i></article>
 <article><span>04 / INVENTORY</span><strong><?php echo number_format((int)$stok); ?></strong><small>Total stok menu</small><i>↗</i></article>
</section>
<section class="dashboard-editorial-bottom">
 <section class="editorial-panel"><header class="editorial-panel-head"><div><span class="eyebrow">CURATED FOR THE DAY</span><h2>Menu pilihan</h2></div><a href="menu.php">Lihat katalog ↗</a></header>
 <section class="mini-menu-grid">
 <?php foreach($menuFavorit as $m): $gambar=fotoDashboard($m); ?>
 <article><img src="<?php echo aman($gambar); ?>" alt="<?php echo aman($m["nama_menu"]); ?>"><div><strong><?php echo aman($m["nama_menu"]); ?></strong><small><?php echo rupiah($m["harga"]); ?></small></div></article>
 <?php endforeach; ?>
 </section></section>
 <aside class="editorial-note"><span class="eyebrow">OUR PHILOSOPHY</span><blockquote class="note-quote">“Good coffee<br>is a <em>good pause.</em>”</blockquote><p>Setiap racikan dibuat untuk menemani cerita, ide, dan momen sederhana.</p><span class="note-sign">KEDAI KOPI SENJA / TANGERANG</span></aside>
</section>
<?php require "footer.php"; ?>
