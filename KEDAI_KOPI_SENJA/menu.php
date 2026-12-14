
<?php
require "koneksi.php";
require "auth.php";

wajib_akses("menu");
require "header.php";

$data = $pdo->query("
    SELECT m.*
    FROM menu m
    INNER JOIN (
        SELECT MIN(id) AS id
        FROM menu
        GROUP BY LOWER(TRIM(nama_menu))
    ) unik ON unik.id = m.id
    ORDER BY m.kategori ASC, m.nama_menu ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================================
   PEMETAAN FOTO PRODUK KEDAI KOPI SENJA
   ========================================= */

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

function fotoKatalog($item) {
    return fotoMenu($item);
}

/* =========================================
   PERHITUNGAN KATALOG
   ========================================= */

$jumlah = count($data);
$jumlahKopi = 0;
$jumlahNonKopi = 0;
$jumlahMakanan = 0;
$stokTipis = 0;

foreach ($data as $item) {
    if ($item["kategori"] == "Kopi") {
        $jumlahKopi++;
    } elseif ($item["kategori"] == "Non-Kopi") {
        $jumlahNonKopi++;
    } else {
        $jumlahMakanan++;
    }

    if ((int)$item["stok"] <= 5) {
        $stokTipis++;
    }
}
?>

<style>
/* =====================================
   FIX LAYOUT KATALOG KEDAI KOPI SENJA
   ===================================== */

/* Statistik */
.catalog-overview {
    display: grid !important;
    grid-template-columns: repeat(5, minmax(0, 1fr)) !important;
    gap: 14px !important;
    margin: 24px 0 !important;
}

.catalog-count {
    display: flex !important;
    flex-direction: column !important;
    justify-content: center !important;
    gap: 7px !important;
    min-width: 0 !important;
    min-height: 105px !important;
    padding: 18px !important;
    border-radius: 14px !important;
    background: #103d30 !important;
    border: 1px solid rgba(255,255,255,.10) !important;
}

.catalog-count strong {
    display: block !important;
    font-size: 27px !important;
    line-height: 1.2 !important;
    color: #c0f45b !important;
}

.catalog-count small {
    display: block !important;
    color: #c6d8ce !important;
}

/* Toolbar */
.catalog-toolbar {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 14px !important;
    margin: 18px 0 !important;
}

.catalog-filters {
    display: flex !important;
    flex-wrap: wrap !important;
    gap: 8px !important;
}

/* Grid produk */
.catalog-grid {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    gap: 20px !important;
    align-items: stretch !important;
}

.product-card {
    display: flex !important;
    flex-direction: column !important;
    min-width: 0 !important;
    height: 100% !important;
    overflow: hidden !important;
    border-radius: 16px !important;
}

.product-card[hidden] {
    display: none !important;
}

/* Foto produk */
.product-photo {
    position: relative !important;
    display: block !important;
    width: 100% !important;
    height: 230px !important;
    min-height: 230px !important;
    max-height: 230px !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden !important;
    background: #103d30 !important;
    aspect-ratio: auto !important;
}

.product-photo img {
    position: absolute !important;
    inset: 0 !important;
    display: block !important;
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    object-position: center !important;
}

/* Label kategori dan stok */
.product-photo .product-category {
    position: absolute !important;
    top: 12px !important;
    left: 12px !important;
    z-index: 3 !important;
}

.product-photo .product-stock {
    position: absolute !important;
    right: 12px !important;
    bottom: 12px !important;
    z-index: 3 !important;
}

/* Produk tanpa gambar */
.product-no-image {
    position: absolute !important;
    inset: 0 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #d7e6dc !important;
}

/* Informasi produk */
.product-info {
    display: flex !important;
    flex: 1 !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    gap: 12px !important;
    min-width: 0 !important;
    padding: 18px !important;
}

.product-info h3 {
    overflow-wrap: anywhere;
}

.product-bottom {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    gap: 12px !important;
}

.product-actions {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}

.product-actions form {
    margin: 0 !important;
}

.product-actions button.product-delete {
    cursor: pointer;
    font: inherit;
    border: 0;
}

/* Tablet */
@media (max-width: 1100px) {
    .catalog-overview {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    }

    .catalog-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    }
}

/* HP */
@media (max-width: 750px) {
    .catalog-overview {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }

    .catalog-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 12px !important;
    }

    .product-photo {
        height: 175px !important;
        min-height: 175px !important;
        max-height: 175px !important;
    }
}

@media (max-width: 420px) {
    .catalog-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<section class="admin-command">

    <header class="admin-command-copy">

        <span class="eyebrow">
            SENJA / MENU LAB 2027
        </span>

        <h1>
            A bigger menu.
            <br>
            <em>More reasons to stay.</em>
        </h1>

        <p>
            Katalog lengkap kopi, minuman segar,
            makanan berat, dan camilan untuk setiap suasana.
        </p>

        <div class="admin-command-meta">
            <span>INVENTORY CONTROL</span>
            <span>CATALOG MANAGEMENT · 2026</span>
        </div>

    </header>

    <aside class="admin-command-visual">

        <div class="admin-orbit orbit-one"></div>
        <div class="admin-orbit orbit-two"></div>

        <span class="admin-command-stamp">
            KS
            <br>
            <small>STUDIO</small>
        </span>

        <span class="admin-command-number">
            01<span>/03</span>
        </span>

    </aside>

</section>

<section class="catalog-head">

    <div>

        <span class="eyebrow">
            THE SENJA MENU LAB / 2027
        </span>

        <h1>
            Find your <em>new favourite.</em>
        </h1>

        <p>
            Dari espresso sampai dessert —
            pilih mood, temukan rasa, nikmati jedanya.
        </p>

    </div>

    <a class="catalog-add" href="menu_form.php">
        <span>＋</span> Tambah produk
    </a>

</section>

<section class="catalog-overview">

    <article class="catalog-count">
        <span class="count-label">TOTAL PRODUK</span>
        <strong><?php echo number_format($jumlah); ?></strong>
        <small>item dalam katalog</small>
    </article>

    <article class="catalog-count">
        <span class="count-label">COFFEE BAR</span>
        <strong><?php echo number_format($jumlahKopi); ?></strong>
        <small>racikan kopi</small>
    </article>

    <article class="catalog-count">
        <span class="count-label">NON-COFFEE</span>
        <strong><?php echo number_format($jumlahNonKopi); ?></strong>
        <small>minuman lainnya</small>
    </article>

    <article class="catalog-count">
        <span class="count-label">FOOD & PASTRY</span>
        <strong><?php echo number_format($jumlahMakanan); ?></strong>
        <small>teman ngopi</small>
    </article>

    <article class="catalog-count catalog-alert">
        <span class="count-label">LOW STOCK</span>
        <strong><?php echo number_format($stokTipis); ?></strong>
        <small>stok 5 atau kurang</small>
    </article>

</section>

<section class="catalog-toolbar">

    <nav class="catalog-filters">

        <button type="button"
            class="filter-chip active"
            data-filter="Semua">
            Semua menu
            <span><?php echo $jumlah; ?></span>
        </button>

        <button type="button"
            class="filter-chip"
            data-filter="Kopi">
            Coffee
        </button>

        <button type="button"
            class="filter-chip"
            data-filter="Non-Kopi">
            Non-coffee
        </button>

        <button type="button"
            class="filter-chip"
            data-filter="Makanan">
            Food & pastry
        </button>

    </nav>

    <label class="catalog-search">
        <span>⌕</span>
        <input
            type="search"
            id="cariMenu"
            placeholder="Cari nama menu..."
            autocomplete="off">
    </label>

</section>

<section class="catalog-grid" id="catalogGrid">

    <?php foreach ($data as $m):

        $gambar = fotoKatalog($m);
        $stok = (int)$m["stok"];

        $kategoriLabel =
            $m["kategori"] == "Kopi"
            ? "COFFEE BAR"
            : (
                $m["kategori"] == "Non-Kopi"
                ? "NON COFFEE"
                : "FROM THE KITCHEN"
            );

    ?>

    <article
        class="product-card"
        data-category="<?php echo aman($m["kategori"]); ?>"
        data-name="<?php echo aman(strtolower($m["nama_menu"])); ?>">

        <figure class="product-photo">

            <?php if ($gambar != ""): ?>

                <img
                    src="<?php echo aman($gambar); ?>"
                    alt="<?php echo aman($m["nama_menu"]); ?>"
                    loading="lazy">

            <?php else: ?>

                <span class="product-no-image">
                    Foto belum tersedia
                </span>

            <?php endif; ?>

            <span class="product-category">
                <?php echo $kategoriLabel; ?>
            </span>

            <span class="product-stock <?php echo $stok <= 5 ? 'low' : ''; ?>">
                <?php echo $stok <= 5 ? 'Stok menipis' : 'Ready'; ?>
            </span>

        </figure>

        <section class="product-info">

            <p class="product-meta">

                <span><?php echo aman($m["kategori"]); ?></span>

                <span>
                    SKU #
                    <?php echo str_pad(
                        (string)$m["id"],
                        3,
                        "0",
                        STR_PAD_LEFT
                    ); ?>
                </span>

            </p>

            <h3>
                <?php echo aman($m["nama_menu"]); ?>
            </h3>

            <footer class="product-bottom">

                <div>

                    <strong>
                        <?php echo rupiah($m["harga"]); ?>
                    </strong>

                    <small>
                        <?php echo number_format($stok); ?> tersedia
                    </small>

                </div>

                <nav class="product-actions">

                    <a
                        class="product-edit"
                        href="menu_form.php?id=<?php echo (int)$m["id"]; ?>"
                        title="Ubah menu">
                        ↗
                    </a>

                    <form method="post" action="menu_hapus.php"
                        onsubmit="return confirm('Hapus menu ini?')">

                        <input
                            type="hidden"
                            name="id"
                            value="<?php echo (int)$m["id"]; ?>">

                        <button
                            type="submit"
                            class="product-delete"
                            title="Hapus menu">
                            ×
                        </button>

                    </form>

                </nav>

            </footer>

        </section>

    </article>

    <?php endforeach; ?>

</section>

<p class="catalog-empty" id="catalogEmpty" hidden>
    Menu tidak ditemukan. Coba kata kunci lain.
</p>

<script>
(function() {

    const chips = document.querySelectorAll(".filter-chip");
    const cards = document.querySelectorAll(".product-card");
    const search = document.getElementById("cariMenu");
    const empty = document.getElementById("catalogEmpty");

    let active = "Semua";

    function applyFilter() {

        const q = search.value.trim().toLowerCase();
        let shown = 0;

        cards.forEach(function(card) {

            const kategori = card.dataset.category;
            const nama = card.dataset.name;

            const cocokKategori =
                active === "Semua" || kategori === active;

            const cocokNama =
                !q || nama.includes(q);

            const tampil =
                cocokKategori && cocokNama;

            card.hidden = !tampil;

            if (tampil) {
                shown++;
            }

        });

        empty.hidden = shown !== 0;
    }

    chips.forEach(function(chip) {

        chip.addEventListener("click", function() {

            active = chip.dataset.filter;

            chips.forEach(function(c) {
                c.classList.toggle("active", c === chip);
            });

            applyFilter();

        });

    });

    search.addEventListener("input", applyFilter);

})();
</script>

<?php require "footer.php"; ?>
