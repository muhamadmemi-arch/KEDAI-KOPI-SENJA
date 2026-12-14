<?php
require "koneksi.php";
require "auth.php";

wajib_akses("menu");

$halamanAktif = "kategori.php";
$kategoriDipilih = trim($_GET["kategori"] ?? "");

/*
 * Mengambil satu data untuk setiap nama produk.
 * Ini mengikuti cara halaman menu.php menghitung produk unik.
 */
$sql = "
    SELECT m.*
    FROM menu m
    INNER JOIN (
        SELECT MIN(id) AS id
        FROM menu
        GROUP BY LOWER(TRIM(nama_menu))
    ) unik ON unik.id = m.id
    ORDER BY m.kategori ASC, m.nama_menu ASC
";
$data = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

/* Ambil daftar kategori yang tersimpan pada tabel kategori. */
$daftarKategori = $pdo->query("
    SELECT id, nama_kategori
    FROM kategori
    ORDER BY nama_kategori ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* Hitung jumlah produk untuk setiap kategori. */
$jumlahKategori = array();
foreach ($daftarKategori as $kat) {
    $jumlahKategori[$kat["nama_kategori"]] = 0;
}

foreach ($data as $item) {
    $namaKategori = trim($item["kategori"] ?? "");
    if ($namaKategori !== "") {
        if (!isset($jumlahKategori[$namaKategori])) {
            $jumlahKategori[$namaKategori] = 0;
        }
        $jumlahKategori[$namaKategori]++;
    }
}

/* Jika ada kategori produk yang belum tercatat di tabel kategori, tetap tampilkan. */
ksort($jumlahKategori);

/* Filter produk sesuai kategori yang dipilih. */
$produk = array();
foreach ($data as $item) {
    if ($kategoriDipilih === "" || trim($item["kategori"] ?? "") === $kategoriDipilih) {
        $produk[] = $item;
    }
}

require "header.php";
?>

<style>
.category-page { color:#f5f5ed; }
.category-hero {
    padding:32px; margin-bottom:25px; border-radius:18px;
    background:linear-gradient(120deg,#0b3025,#124c38);
    border:1px solid rgba(180,255,90,.15);
    display:flex; justify-content:space-between; align-items:center; gap:20px;
}
.category-hero .eyebrow { color:#b7ef61; font-size:10px; letter-spacing:3px; }
.category-hero h1 { font-size:clamp(25px,4vw,42px); margin:15px 0 10px; line-height:1.15; }
.category-hero h1 em { color:#b7ef61; font-family:Georgia,serif; }
.category-hero p { color:#c4d5ca; max-width:500px; line-height:1.7; }
.category-stamp {
    width:110px; height:110px; flex-shrink:0; border:1px solid #b7ef61;
    border-radius:50%; display:flex; align-items:center; justify-content:center;
    color:#b7ef61; font-size:30px; font-weight:bold;
}
.category-overview {
    display:grid; grid-template-columns:repeat(4,minmax(0,1fr));
    gap:14px; margin-bottom:30px;
}
.category-count {
    padding:20px; border-radius:14px; background:#10382c;
    border:1px solid rgba(255,255,255,.07);
}
.category-count span { display:block; color:#b7ef61; font-size:10px; letter-spacing:1.5px; }
.category-count strong { display:block; font-size:30px; margin:12px 0 5px; }
.category-count small { color:#a9bdb2; }
.category-section-title { margin:30px 0 16px; }
.category-section-title h2 { font-size:21px; margin-bottom:6px; }
.category-section-title p { color:#a9bdb2; font-size:13px; }
.category-cards {
    display:grid; grid-template-columns:repeat(3,minmax(0,1fr));
    gap:15px; margin-bottom:28px;
}
.category-card {
    display:block; text-decoration:none; color:#f5f5ed; padding:22px;
    border-radius:15px; background:#10382c;
    border:1px solid rgba(255,255,255,.08); transition:.2s;
}
.category-card:hover,.category-card.active {
    border-color:#b7ef61; background:#174a37; transform:translateY(-3px);
}
.category-card .category-icon { font-size:25px; margin-bottom:18px; }
.category-card strong { display:block; font-size:16px; }
.category-card small { display:block; margin-top:8px; color:#b7ef61; }
.category-add {
    display:flex; flex-wrap:wrap; align-items:end; gap:12px;
    padding:18px; margin:20px 0 28px; border-radius:14px;
    background:#10382c; border:1px solid rgba(255,255,255,.08);
}
.category-add label { display:block; color:#c4d5ca; font-size:12px; margin-bottom:7px; }
.category-add input {
    min-width:240px; max-width:100%; padding:11px 14px; color:#fff;
    background:#06271e; border:1px solid #285c47; border-radius:8px;
}
.category-add button {
    padding:11px 18px; border:0; border-radius:8px; cursor:pointer;
    color:#102719; background:#b7ef61; font-weight:bold;
}
.category-message { padding:11px 14px; margin:12px 0; border-radius:8px; background:#10382c; color:#b7ef61; }
.category-toolbar {
    display:flex; justify-content:space-between; align-items:center;
    flex-wrap:wrap; gap:12px; margin:20px 0;
}
.category-search input {
    background:#10382c; color:white; border:1px solid #285c47;
    border-radius:25px; padding:12px 18px; outline:none; min-width:230px;
}
.category-table-wrap { overflow-x:auto; border-radius:12px; }
.category-table { width:100%; border-collapse:collapse; min-width:650px; }
.category-table th {
    background:#123e30; color:#b7ef61; padding:14px;
    text-align:left; font-size:12px;
}
.category-table td {
    padding:13px 14px; border-bottom:1px solid rgba(255,255,255,.07); font-size:13px;
}
.category-table tr:hover td { background:rgba(183,239,97,.06); }
.category-label {
    display:inline-block; padding:5px 11px; border-radius:20px;
    background:rgba(183,239,97,.12); color:#b7ef61; font-size:11px;
}
.category-empty { padding:25px; text-align:center; color:#b7bdb5; }
.filter-chip {
    display:inline-block; color:#b7ef61; border:1px solid #477052;
    padding:9px 14px; border-radius:20px; text-decoration:none;
}
@media(max-width:850px) {
    .category-overview { grid-template-columns:repeat(2,1fr); }
    .category-cards { grid-template-columns:repeat(2,minmax(0,1fr)); }
}
@media(max-width:550px) {
    .category-hero { padding:22px; }
    .category-stamp { display:none; }
    .category-overview,.category-cards { grid-template-columns:1fr 1fr; gap:9px; }
    .category-count { padding:14px; }
}
</style>

<div class="category-page">
    <section class="category-hero">
        <div>
            <span class="eyebrow">SENJA / CATEGORY MANAGEMENT</span>
            <h1>Organize your menu.<br><em>Define your taste.</em></h1>
            <p>Kelola kategori produk Kedai Kopi Senja dan pantau seluruh produk dalam satu halaman.</p>
        </div>
        <div class="category-stamp">KS</div>
    </section>

    <?php if (isset($_GET["pesan"])): ?>
        <div class="category-message">
            <?php
            $pesan = $_GET["pesan"];
            if ($pesan === "berhasil") echo "Kategori berhasil ditambahkan.";
            elseif ($pesan === "kosong") echo "Nama kategori wajib diisi.";
            elseif ($pesan === "terlalu_panjang") echo "Nama kategori maksimal 100 karakter.";
            elseif ($pesan === "sudah_ada") echo "Kategori tersebut sudah terdaftar.";
            ?>
        </div>
    <?php endif; ?>

    <section class="category-overview">
        <article class="category-count">
            <span>TOTAL KATEGORI</span>
            <strong><?php echo count($daftarKategori); ?></strong>
            <small>kategori terdaftar</small>
        </article>
        <article class="category-count">
            <span>TOTAL PRODUK</span>
            <strong><?php echo count($data); ?></strong>
            <small>produk dalam katalog</small>
        </article>
        <article class="category-count">
            <span>COFFEE BAR</span>
            <strong><?php echo (int)($jumlahKategori["Kopi"] ?? 0); ?></strong>
            <small>produk kopi</small>
        </article>
        <article class="category-count">
            <span>FOOD &amp; PASTRY</span>
            <strong><?php echo (int)($jumlahKategori["Makanan"] ?? 0); ?></strong>
            <small>produk makanan</small>
        </article>
    </section>

    <section class="category-section-title">
        <h2>Explore Categories</h2>
        <p>Pilih kategori untuk melihat daftar produk di dalamnya.</p>
    </section>

    <section class="category-cards">
        <a class="category-card <?php echo $kategoriDipilih === "" ? "active" : ""; ?>" href="kategori.php">
            <div class="category-icon">☕</div>
            <strong>Semua Kategori</strong>
            <small><?php echo count($data); ?> produk</small>
        </a>

        <?php foreach ($daftarKategori as $kat): ?>
            <?php
            $namaKat = $kat["nama_kategori"];
            $ikon = "🍰";
            if ($namaKat === "Kopi") $ikon = "☕";
            elseif ($namaKat === "Non-Kopi") $ikon = "🥤";
            elseif ($namaKat === "Makanan") $ikon = "🥐";
            ?>
            <a class="category-card <?php echo $kategoriDipilih === $namaKat ? "active" : ""; ?>"
               href="kategori.php?kategori=<?php echo urlencode($namaKat); ?>">
                <div class="category-icon"><?php echo $ikon; ?></div>
                <strong><?php echo htmlspecialchars($namaKat, ENT_QUOTES, "UTF-8"); ?></strong>
                <small><?php echo (int)($jumlahKategori[$namaKat] ?? 0); ?> produk</small>
            </a>
        <?php endforeach; ?>
    </section>

    <form class="category-add" method="post" action="kategori_simpan.php">
        <div>
            <label for="nama_kategori">Tambah kategori baru</label>
            <input type="text" name="nama_kategori" id="nama_kategori"
                   maxlength="100" placeholder="Contoh: Dessert" required>
        </div>
        <button type="submit">＋ Simpan Kategori</button>
    </form>

    <section class="category-section-title">
        <h2><?php echo $kategoriDipilih !== "" ? "Products / " . htmlspecialchars($kategoriDipilih, ENT_QUOTES, "UTF-8") : "All Products"; ?></h2>
        <p>Menampilkan <?php echo count($produk); ?> produk.</p>
    </section>

    <div class="category-toolbar">
        <a class="filter-chip" href="kategori.php">Tampilkan Semua</a>
        <label class="category-search">
            <input type="search" id="cariKategori" placeholder="Cari nama produk...">
        </label>
    </div>

    <div class="category-table-wrap">
        <table class="category-table">
            <thead>
                <tr><th>No.</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th></tr>
            </thead>
            <tbody id="daftarProduk">
            <?php if (count($produk) > 0): ?>
                <?php $no = 1; foreach ($produk as $p): ?>
                    <tr class="baris-produk">
                        <td><?php echo $no++; ?></td>
                        <td class="nama-produk"><?php echo htmlspecialchars($p["nama_menu"], ENT_QUOTES, "UTF-8"); ?></td>
                        <td><span class="category-label"><?php echo htmlspecialchars($p["kategori"], ENT_QUOTES, "UTF-8"); ?></span></td>
                        <td><?php echo function_exists("rupiah") ? rupiah($p["harga"]) : "Rp " . number_format((float)$p["harga"], 0, ",", "."); ?></td>
                        <td><?php echo (int)$p["stok"]; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="category-empty">Belum ada produk dalam kategori ini.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p class="category-empty" id="hasilKosong" hidden>Produk tidak ditemukan.</p>

    <div style="margin-top:25px;">
        <a class="catalog-add" href="menu_form.php">＋ Tambah Produk</a>
    </div>
</div>

<script>
(function() {
    const pencarian = document.getElementById("cariKategori");
    const baris = document.querySelectorAll(".baris-produk");
    const kosong = document.getElementById("hasilKosong");
    if (!pencarian || !kosong) return;

    pencarian.addEventListener("input", function() {
        const kata = this.value.toLowerCase().trim();
        let jumlah = 0;
        baris.forEach(function(item) {
            const nama = item.querySelector(".nama-produk").textContent.toLowerCase();
            const tampil = nama.includes(kata);
            item.style.display = tampil ? "" : "none";
            if (tampil) jumlah++;
        });
        kosong.hidden = jumlah !== 0;
    });
})();
</script>

<?php require "footer.php"; ?>
