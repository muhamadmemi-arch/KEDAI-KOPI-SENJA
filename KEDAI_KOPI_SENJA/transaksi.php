
<?php
require "koneksi.php";
require "auth.php";

wajib_akses("transaksi");

$menu = $pdo->query("
    SELECT m.id, m.nama_menu, m.harga, m.stok, m.gambar, m.kategori
    FROM menu m
    INNER JOIN (
        SELECT MIN(id) AS id
        FROM menu
        GROUP BY LOWER(TRIM(nama_menu))
    ) unik ON unik.id = m.id
    WHERE m.stok > 0
    ORDER BY m.nama_menu
")->fetchAll();

function fotoMenu($item) {
    $path = trim((string)($item["gambar"] ?? ""));

    if ($path !== "") {
        $path = str_replace("\\", "/", $path);

        if (is_file(__DIR__ . "/" . $path)) {
            return $path;
        }

        $namaFile = basename($path);

        if (is_file(__DIR__ . "/assets/menu/" . $namaFile)) {
            return "assets/menu/" . $namaFile;
        }
    }

    $nama = strtolower(trim((string)($item["nama_menu"] ?? "")));

    $map = array(
        "kopi senja" => "kopi_senja.jpg",
        "kopi susu gula aren" => "kopi_susu_gula_aren.jpg",
        "americano" => "americano.jpg",
        "espresso" => "espresso.jpg",
        "cappuccino" => "cappuccino.jpg",
        "cafe latte" => "cafe_latte.jpg",
        "flat white" => "cafe_latte.jpg",
        "vanilla latte" => "cafe_latte.jpg",
        "caramel macchiato" => "caramel_macchiato.jpg",
        "butterscotch latte" => "caramel_macchiato.jpg",
        "cold brew" => "cold_brew.jpg",
        "mocha" => "cokelat_mocha.jpg",
        "matcha latte" => "matcha_latte.jpg",
        "dirty matcha" => "matcha_latte.jpg",
        "hojicha latte" => "matcha_latte.jpg",
        "lemon tea" => "lemon_tea.jpg",
        "iced lemon tea" => "lemon_tea.jpg",
        "lychee tea" => "lemon_tea.jpg",
        "peach tea" => "lemon_tea.jpg",
        "passion fruit tea" => "lemon_tea.jpg",
        "yuzu honey" => "lemon_tea.jpg",
        "es teh manis" => "es_teh_real.jpg",
        "es jeruk peras" => "es_jeruk_real.jpg",
        "es jeruk nipis" => "es_jeruk_real.jpg",
        "chicken katsu rice" => "chicken_katsu_rice_real.jpg",
        "chicken wings bbq" => "chicken_wings_real.jpg",
        "dimsum ayam" => "dimsum_real.jpg",
        "cireng bumbu rujak" => "cireng_real.jpg",
        "kentang goreng original" => "kentang_goreng_real.jpg",
        "kentang goreng keju" => "kentang_goreng_real.jpg",
        "kentang goreng bbq" => "kentang_goreng_real.jpg",
        "kentang wedges" => "kentang_goreng_real.jpg",
        "mie rebus original" => "indomie_kuah_susu_real.jpg",
        "mie rebus telur" => "indomie_kuah_susu_real.jpg",
        "mie rebus seafood" => "indomie_kuah_susu_real.jpg",
        "mie goreng original" => "indomie_kuah_susu_real.jpg",
        "mie goreng spesial" => "indomie_kuah_susu_real.jpg",
        "mie nyemek spesial" => "indomie_kuah_susu_real.jpg",
        "indomie kuah susu" => "indomie_kuah_susu_real.jpg",
        "croissant" => "croissant.jpg",
        "butter croissant" => "croissant.jpg",
        "cinnamon roll" => "cinnamon_roll.jpg",
        "brownies" => "brownies.jpg",
        "fudgy brownies" => "brownies.jpg",
        "grilled cheese" => "grilled_cheese.jpg",
        "grilled cheese sandwich" => "grilled_cheese.jpg",
        "roti bakar" => "grilled_cheese.jpg",
        "roti bakar cokelat keju" => "grilled_cheese.jpg"
    );

    if (isset($map[$nama])) {
        $alternatif = "assets/menu/" . $map[$nama];

        if (is_file(__DIR__ . "/" . $alternatif)) {
            return $alternatif;
        }
    }

    return "";
}

function fotoPOS($item) {
    return fotoMenu($item);
}

function kategoriPOS($menu) {
    $nama = strtolower(trim($menu["nama_menu"]));

    if ($menu["kategori"] === "Kopi") return "Coffee";

    if (preg_match('/\btea\b|\bteh\b|lemon tea|lychee tea|peach tea|yuzu/', $nama)) {
        return "Tea Series";
    }

    if (preg_match('/milk|susu|milo|strawberry milk|taro/', $nama)) {
        return "Milk Series";
    }

    if ($menu["kategori"] === "Non-Kopi") return "Non-Coffee";

    if (preg_match('/croissant|cinnamon|brownies|pastry|waffle|pancake/', $nama)) {
        return "Pastry";
    }

    return "Food";
}

$kategoriPOS = array(
    "Coffee" => 0,
    "Non-Coffee" => 0,
    "Tea Series" => 0,
    "Milk Series" => 0,
    "Food" => 0,
    "Pastry" => 0
);

foreach ($menu as $m) {
    $k = kategoriPOS($m);
    $kategoriPOS[$k]++;
}

$counts = array("Semua" => count($menu)) + $kategoriPOS;

$featured = $pdo->query("
    SELECT m.id, m.nama_menu, m.harga, m.stok, m.gambar, m.kategori
    FROM menu m
    INNER JOIN (
        SELECT MIN(id) AS id
        FROM menu
        GROUP BY LOWER(TRIM(nama_menu))
    ) unik ON unik.id = m.id
    WHERE m.stok > 0
    ORDER BY CASE m.kategori
        WHEN 'Kopi' THEN 1
        WHEN 'Non-Kopi' THEN 2
        WHEN 'Makanan' THEN 3
        ELSE 4
    END, m.id ASC
    LIMIT 3
")->fetchAll();

require "header.php";
?>

<style>
/* KEDAI KOPI SENJA - KASIR POS */

.pos-screen {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 340px;
    gap: 22px;
    align-items: start;
    padding: 24px;
    color: #f5f5ed;
}

.pos-center {
    min-width: 0;
}

.pos-hero {
    min-height: 250px;
    padding: 35px;
    border-radius: 22px;
    background: linear-gradient(120deg, #104936, #092d23);
    border: 1px solid #245b46;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    overflow: hidden;
}

.hero-copy h1 {
    font-size: clamp(28px, 3vw, 42px);
    margin: 15px 0;
}

.hero-copy p {
    color: #c7d8ce;
    line-height: 1.7;
}

.hero-script {
    color: #b7ef61;
}

.hero-cta {
    display: inline-block;
    margin-top: 15px;
    color: #b7ef61;
    text-decoration: none;
}

.hero-sticker {
    background: #b7ef61;
    color: #092d23;
    padding: 16px;
    border-radius: 50%;
    font-weight: bold;
    text-align: center;
    transform: rotate(10deg);
}

.hero-pagination {
    position: absolute;
    bottom: 18px;
    right: 25px;
    display: flex;
    gap: 7px;
}

.hero-pagination i {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #b7ef61;
}

.pos-categories {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 10px;
    margin: 22px 0;
}

.category-tile {
    border: 1px solid #285541;
    border-radius: 13px;
    background: #103b2e;
    color: #fff;
    padding: 13px 8px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
    cursor: pointer;
    text-align: left;
}

.category-tile.active,
.category-tile:hover {
    background: #b7ef61;
    color: #092d23;
    border-color: #b7ef61;
}

.cat-icon {
    font-size: 22px;
}

.category-tile small {
    display: block;
    margin-top: 4px;
}

.recommended-section,
.full-menu-section {
    margin-top: 25px;
}

.pos-section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 16px;
}

.pos-section-title h2 {
    font-size: 22px;
    margin: 0;
}

.pos-section-title a {
    color: #b7ef61;
    text-decoration: none;
}

.recommended-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
}

.recommend-card {
    min-width: 0;
    position: relative;
    background: #103b2e;
    border: 1px solid #285541;
    border-radius: 16px;
    overflow: hidden;
}

.recommend-card > img {
    width: 100%;
    height: 190px;
    display: block;
    object-fit: cover;
}

.recommend-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #b7ef61;
    color: #092d23;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
}

.recommend-info {
    padding: 14px;
    display: flex;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

.recommend-info strong {
    display: block;
}

.recommend-info b {
    color: #b7ef61;
}

.add-product {
    border: 0;
    background: #b7ef61;
    color: #092d23;
    border-radius: 9px;
    width: 32px;
    height: 32px;
    font-size: 20px;
    cursor: pointer;
}

.add-product:hover {
    background: #d2ff8b;
}

.pos-menu-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
}

.pos-product-card {
    min-width: 0;
    overflow: hidden;
    background: #103b2e;
    border: 1px solid #285541;
    border-radius: 15px;
}

.pos-product-card[hidden] {
    display: none !important;
}

.pos-product-photo {
    height: 175px;
    margin: 0;
    position: relative;
    overflow: hidden;
    background: #092d23;
}

.pos-product-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.pos-product-photo > span {
    position: absolute;
    top: 12px;
    left: 12px;
    background: rgba(0,0,0,.65);
    color: white;
    padding: 5px 9px;
    border-radius: 15px;
    font-size: 10px;
}

.pos-product-info {
    padding: 13px;
}

.pos-product-info > strong {
    display: block;
    min-height: 38px;
}

.pos-product-info > div {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 10px 0 5px;
}

.pos-product-info b {
    color: #b7ef61;
}

.pos-product-info small {
    color: #b8c9bd;
}

.pos-cart-panel {
    position: sticky;
    top: 15px;
    background: #103b2e;
    border: 1px solid #285541;
    border-radius: 17px;
    padding: 17px;
    min-width: 0;
}

.cart-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #285541;
    padding-bottom: 14px;
}

.cart-heading h2 {
    font-size: 19px;
    margin: 0;
}

.cart-heading button {
    background: transparent;
    border: 0;
    color: white;
    cursor: pointer;
    font-size: 18px;
}

.cart-customer {
    margin: 17px 0;
}

.cart-customer label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
}

.cart-customer input,
.discount-row select,
.sort-control select {
    width: 100%;
    padding: 11px;
    border-radius: 9px;
    border: 1px solid #37624f;
    background: #092d23;
    color: white;
}

.cart-items {
    max-height: 340px;
    overflow-y: auto;
}

.cart-empty {
    text-align: center;
    padding: 35px 10px;
    color: #c1d2c7;
}

.cart-empty span {
    display: block;
    font-size: 32px;
    margin-bottom: 10px;
}

.cart-empty strong,
.cart-empty small {
    display: block;
    margin-top: 7px;
}

.cart-line {
    display: grid;
    grid-template-columns: 45px minmax(0, 1fr) auto;
    gap: 9px;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #285541;
}

.cart-line img {
    width: 45px;
    height: 45px;
    object-fit: cover;
    border-radius: 8px;
}

.cart-line-name strong,
.cart-line-name b {
    display: block;
    font-size: 12px;
}

.cart-line-name b {
    color: #b7ef61;
    margin-top: 5px;
}

.qty-control {
    display: flex;
    align-items: center;
    gap: 7px;
}

.qty-control button {
    border: 0;
    background: #b7ef61;
    color: #092d23;
    border-radius: 6px;
    width: 23px;
    height: 23px;
    cursor: pointer;
}

.cart-summary {
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px solid #285541;
}

.cart-summary > div {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 13px;
}

.discount-row {
    align-items: center;
}

.discount-row select {
    width: 85px;
    padding: 7px;
}

.cart-total {
    border-top: 1px solid #285541;
    padding-top: 14px;
    font-size: 17px;
}

.cart-total strong {
    color: #b7ef61;
    font-size: 21px;
}

.payment-actions {
    display: grid;
    gap: 9px;
    margin-top: 18px;
}

.payment-actions button {
    width: 100%;
    padding: 12px;
    border-radius: 9px;
    border: 1px solid #b7ef61;
    cursor: pointer;
    font-weight: bold;
}

.pay-cash {
    background: #b7ef61;
    color: #092d23;
}

.pay-qris {
    background: #164b39;
    color: white;
}

.save-order {
    background: transparent;
    color: #b7ef61;
}

.qris-note {
    color: #a9c1b3;
    font-size: 10px;
    line-height: 1.5;
}

.sort-control {
    display: flex;
    align-items: center;
    gap: 8px;
}

.sort-control select {
    width: auto;
}

.empty-menu {
    padding: 25px;
    text-align: center;
    color: #c1d2c7;
}

.pos-image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #b7ef61;
    font-size: 40px;
}

/* Tablet */
@media(max-width: 1100px) {
    .pos-screen {
        grid-template-columns: 1fr;
    }

    .pos-cart-panel {
        position: static;
    }

    .pos-categories {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}

/* HP */
@media(max-width: 650px) {
    .pos-screen {
        padding: 12px;
    }

    .pos-hero {
        padding: 22px;
        min-height: 200px;
    }

    .hero-sticker {
        display: none;
    }

    .pos-categories {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .recommended-grid,
    .pos-menu-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .recommend-card > img,
    .pos-product-photo {
        height: 145px;
    }

    .pos-section-title {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media(max-width: 380px) {
    .recommended-grid,
    .pos-menu-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<section class="pos-screen">
 <section class="pos-center">

  <section class="pos-hero">
   <header class="hero-copy">
    <span class="hero-script">Menu Spesial</span>
    <h1>Kopi Senja Signature</h1>
    <p>Perpaduan espresso, susu segar,<br>dan gula aren khas Kedai Kopi Senja.</p>
    <a href="#menuLengkap" class="hero-cta">Pesan Sekarang <b>→</b></a>
   </header>

   <span class="hero-sticker">Best<br>Seller</span>
   <span class="hero-pagination"><i></i><i></i><i></i></span>
  </section>

  <nav class="pos-categories" aria-label="Kategori menu">
   <button type="button" class="category-tile active" data-category="Semua">
    <span class="cat-icon">☕</span>
    <span><b>Semua</b><small>Menu (<?php echo $counts["Semua"]; ?>)</small></span>
   </button>

   <button type="button" class="category-tile" data-category="Coffee">
    <span class="cat-icon">♨</span>
    <span><b>Coffee</b><small>(<?php echo $counts["Coffee"]; ?>)</small></span>
   </button>

   <button type="button" class="category-tile" data-category="Non-Coffee">
    <span class="cat-icon">🥤</span>
    <span><b>Non-Coffee</b><small>(<?php echo $counts["Non-Coffee"]; ?>)</small></span>
   </button>

   <button type="button" class="category-tile" data-category="Tea Series">
    <span class="cat-icon">🍃</span>
    <span><b>Tea Series</b><small>(<?php echo $counts["Tea Series"]; ?>)</small></span>
   </button>

   <button type="button" class="category-tile" data-category="Milk Series">
    <span class="cat-icon">🥛</span>
    <span><b>Milk Series</b><small>(<?php echo $counts["Milk Series"]; ?>)</small></span>
   </button>

   <button type="button" class="category-tile" data-category="Food">
    <span class="cat-icon">🍔</span>
    <span><b>Food</b><small>(<?php echo $counts["Food"]; ?>)</small></span>
   </button>

   <button type="button" class="category-tile" data-category="Pastry">
    <span class="cat-icon">🥐</span>
    <span><b>Pastry</b><small>(<?php echo $counts["Pastry"]; ?>)</small></span>
   </button>
  </nav>

  <section class="recommended-section">
   <header class="pos-section-title">
    <h2>✦ Rekomendasi Hari Ini</h2>
    <a href="#menuLengkap">Lihat Semua →</a>
   </header>

   <section class="recommended-grid">
    <?php foreach($featured as $i => $m): $img = fotoPOS($m); ?>
    <article class="recommend-card">
     <?php if ($img !== ""): ?>
      <img src="<?php echo aman($img); ?>" alt="<?php echo aman($m["nama_menu"]); ?>">
     <?php else: ?>
      <div class="pos-image-placeholder"><span>☕</span></div>
     <?php endif; ?>

     <span class="recommend-badge">
      <?php echo $m["kategori"] === "Kopi" ? '✦ Best Seller' : ($m["kategori"] === "Non-Kopi" ? '✦ New' : '♡ Favorit'); ?>
     </span>

     <section class="recommend-info">
      <strong><?php echo aman($m["nama_menu"]); ?></strong>
      <b><?php echo rupiah($m["harga"]); ?></b>
     </section>

     <button type="button" class="add-product" data-add="<?php echo (int)$m["id"]; ?>">＋</button>
    </article>
    <?php endforeach; ?>

    <?php if (!$featured): ?>
     <div class="empty-menu">Belum ada menu tersedia.</div>
    <?php endif; ?>
   </section>
  </section>

  <section class="full-menu-section" id="menuLengkap">
   <header class="pos-section-title">
    <h2>▦ Menu Lengkap</h2>

    <section class="sort-control">
     <label for="sortMenu">Urutkan:</label>
     <select id="sortMenu">
      <option value="popular">Terpopuler</option>
      <option value="name">Nama A–Z</option>
      <option value="price-low">Harga terendah</option>
      <option value="price-high">Harga tertinggi</option>
     </select>
    </section>
   </header>

   <section class="pos-menu-grid" id="posMenuGrid">
    <?php foreach($menu as $i => $m): $img = fotoPOS($m); ?>
    <article class="pos-product-card"
     data-id="<?php echo (int)$m["id"]; ?>"
     data-name="<?php echo aman(strtolower($m["nama_menu"])); ?>"
     data-category="<?php echo aman(kategoriPOS($m)); ?>"
     data-price="<?php echo (int)$m["harga"]; ?>"
     data-stock="<?php echo (int)$m["stok"]; ?>"
     data-image="<?php echo aman($img); ?>">

     <figure class="pos-product-photo">
      <?php if ($img !== ""): ?>
       <img src="<?php echo aman($img); ?>" alt="<?php echo aman($m["nama_menu"]); ?>" loading="lazy">
      <?php else: ?>
       <div class="pos-image-placeholder"><span>☕</span></div>
      <?php endif; ?>

      <span>
       <?php echo $m["kategori"] === "Kopi" ? "COFFEE" : ($m["kategori"] === "Non-Kopi" ? "NON-COFFEE" : "FOOD"); ?>
      </span>
     </figure>

     <section class="pos-product-info">
      <strong><?php echo aman($m["nama_menu"]); ?></strong>

      <div>
       <b><?php echo rupiah($m["harga"]); ?></b>
       <button type="button" class="add-product" data-add="<?php echo (int)$m["id"]; ?>">＋</button>
      </div>

      <small><?php echo (int)$m["stok"]; ?> tersedia</small>
     </section>
    </article>
    <?php endforeach; ?>
   </section>

   <div class="empty-menu" id="emptySearch" hidden>
    Menu tidak ditemukan. Coba kata kunci lain.
   </div>
  </section>

 </section>

 <aside class="pos-cart-panel">
  <header class="cart-heading">
   <h2>🛒 Pesanan <span id="cartCount">0</span></h2>
   <button type="button" id="clearCart" title="Kosongkan pesanan">🗑</button>
  </header>

  <form id="checkoutForm" method="post" action="simpan_transaksi.php">

   <section class="cart-customer">
    <label for="namaPelanggan">Nama pelanggan</label>
    <input id="namaPelanggan" name="nama_pelanggan" maxlength="100" placeholder="Nama pelanggan (opsional)">
   </section>

   <section class="cart-items" id="cartItems">
    <section class="cart-empty">
     <span>☕</span>
     <strong>Pesanan masih kosong</strong>
     <small>Pilih menu untuk mulai membuat pesanan.</small>
    </section>
   </section>

   <section class="cart-summary">
    <div><span>Subtotal</span><b id="cartSubtotal">Rp 0</b></div>

    <div class="discount-row">
     <label for="discountSelect">Diskon</label>
     <select id="discountSelect" name="diskon_persen">
      <option value="0">0%</option>
      <option value="5">5%</option>
      <option value="10">10%</option>
      <option value="15">15%</option>
     </select>
     <b id="cartDiscount">- Rp 0</b>
    </div>

    <div class="cart-total">
     <span>Total</span>
     <strong id="cartTotal">Rp 0</strong>
    </div>
   </section>

   <input type="hidden" name="payment_method" id="paymentMethod" value="Tunai">

   <section class="payment-actions">
    <button type="button" class="pay-cash" data-payment="Tunai">▣ Bayar Tunai</button>
    <button type="button" class="pay-qris" data-payment="QRIS">▤ Bayar QRIS</button>
    <button type="button" class="save-order" id="saveOrder">▱ Simpan Pesanan</button>
   </section>

   <p class="qris-note">
    QRIS saat ini dicatat sebagai metode pembayaran.
    Integrasi penyedia QRIS belum diaktifkan.
   </p>

  </form>
 </aside>
</section>

<script>
(function() {
    const cards = Array.from(document.querySelectorAll(".pos-product-card"));
    const cart = {};
    const cartItems = document.getElementById("cartItems");
    const search = document.getElementById("globalSearch");

    let activeCategory = "Semua";

    const rupiah = n => "Rp " + Number(n || 0).toLocaleString("id-ID");

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, c => ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        }[c]));
    }

    function add(id) {
        const card = cards.find(c => Number(c.dataset.id) === Number(id));

        if (!card) return;

        const key = card.dataset.id;

        if (cart[key]) {
            if (cart[key].qty >= Number(card.dataset.stock)) {
                alert("Stok tidak mencukupi.");
                return;
            }

            cart[key].qty++;
        } else {
            cart[key] = {
                id: key,
                name: card.querySelector(".pos-product-info strong").textContent,
                price: Number(card.dataset.price),
                stock: Number(card.dataset.stock),
                image: card.dataset.image,
                qty: 1
            };
        }

        renderCart();
    }

    function renderCart() {
        let subtotal = 0;
        let count = 0;

        const entries = Object.values(cart);

        if (!entries.length) {
            cartItems.innerHTML =
                '<section class="cart-empty"><span>☕</span><strong>Pesanan masih kosong</strong><small>Pilih menu untuk mulai membuat pesanan.</small></section>';
        } else {
            cartItems.innerHTML = entries.map(item => {
                subtotal += item.price * item.qty;
                count += item.qty;

                return '<div class="cart-line">' +
                    (item.image
                        ? '<img src="' + escapeHtml(item.image) + '" alt="">'
                        : '<span class="cart-image-placeholder">☕</span>') +

                    '<section class="cart-line-name">' +
                    '<strong>' + escapeHtml(item.name) + '</strong>' +
                    '<b>' + rupiah(item.price) + '</b>' +
                    '</section>' +

                    '<span class="qty-control">' +
                    '<button type="button" data-minus="' + item.id + '">−</button>' +
                    '<span>' + item.qty + '</span>' +
                    '<button type="button" data-plus="' + item.id + '">＋</button>' +
                    '</span>' +

                    '<input type="hidden" name="menu_id[]" value="' + item.id + '">' +
                    '<input type="hidden" name="jumlah[]" value="' + item.qty + '">' +
                    '</div>';
            }).join("");
        }

        const pct = Number(document.getElementById("discountSelect").value || 0);
        const discount = Math.round(subtotal * pct / 100);
        const total = subtotal - discount;

        document.getElementById("cartCount").textContent = count;
        document.getElementById("cartSubtotal").textContent = rupiah(subtotal);
        document.getElementById("cartDiscount").textContent = "- " + rupiah(discount);
        document.getElementById("cartTotal").textContent = rupiah(total);
    }

    document.addEventListener("click", e => {
        const addBtn = e.target.closest("[data-add]");

        if (addBtn) {
            add(addBtn.dataset.add);
            return;
        }

        const plus = e.target.closest("[data-plus]");

        if (plus) {
            const x = cart[plus.dataset.plus];

            if (x && x.qty < x.stock) {
                x.qty++;
            } else {
                alert("Stok tidak mencukupi.");
            }

            renderCart();
            return;
        }

        const minus = e.target.closest("[data-minus]");

        if (minus) {
            const x = cart[minus.dataset.minus];

            if (x) {
                x.qty--;

                if (x.qty <= 0) {
                    delete cart[minus.dataset.minus];
                }
            }

            renderCart();
        }
    });

    document.getElementById("clearCart").addEventListener("click", () => {
        Object.keys(cart).forEach(k => delete cart[k]);
        renderCart();
    });

    document.getElementById("discountSelect").addEventListener("change", renderCart);

    function filter() {
        const q = search ? search.value.trim().toLowerCase() : "";
        let visible = 0;

        cards.forEach(c => {
            const ok =
                (activeCategory === "Semua" || c.dataset.category === activeCategory) &&
                (!q || c.dataset.name.includes(q));

            c.hidden = !ok;

            if (ok) visible++;
        });

        document.getElementById("emptySearch").hidden = visible !== 0;
    }

    document.querySelectorAll(".category-tile").forEach(b => {
        b.addEventListener("click", () => {
            activeCategory = b.dataset.category;

            document.querySelectorAll(".category-tile").forEach(x => {
                x.classList.toggle("active", x === b);
            });

            filter();
        });
    });

    if (search) {
        search.addEventListener("input", filter);
    }

    document.getElementById("sortMenu").addEventListener("change", e => {
        const grid = document.getElementById("posMenuGrid");
        const sorted = cards.slice();

        if (e.target.value === "name") {
            sorted.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name));
        }

        if (e.target.value === "price-low") {
            sorted.sort((a, b) => Number(a.dataset.price) - Number(b.dataset.price));
        }

        if (e.target.value === "price-high") {
            sorted.sort((a, b) => Number(b.dataset.price) - Number(a.dataset.price));
        }

        if (e.target.value === "popular") {
            sorted.sort((a, b) => Number(a.dataset.id) - Number(b.dataset.id));
        }

        sorted.forEach(c => grid.appendChild(c));
    });

    document.getElementById("saveOrder").addEventListener("click", () => submit("Simpan"));

    document.querySelectorAll("[data-payment]").forEach(b => {
        b.addEventListener("click", () => submit(b.dataset.payment));
    });

    function submit(method) {
        if (!Object.keys(cart).length) {
            alert("Pilih minimal satu menu terlebih dahulu.");
            return;
        }

        const customer = document.getElementById("namaPelanggan");

        if (!customer.value.trim()) {
            customer.value = "Pelanggan Umum";
        }

        document.getElementById("paymentMethod").value =
            method === "Simpan" ? "Tunai" : method;

        document.getElementById("checkoutForm").submit();
    }

    document.addEventListener("keydown", e => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k" && search) {
            e.preventDefault();
            search.focus();
        }
    });

    const noticeBtn = document.getElementById("noticeBtn");

    if (noticeBtn) {
        noticeBtn.addEventListener("click", () => {
            alert("Belum ada notifikasi baru.");
        });
    }

    const fullscreenBtn = document.getElementById("fullscreenBtn");

    if (fullscreenBtn) {
        fullscreenBtn.addEventListener("click", () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen?.();
            } else {
                document.exitFullscreen?.();
            }
        });
    }

    renderCart();
})();
</script>

<?php require "footer.php"; ?>
