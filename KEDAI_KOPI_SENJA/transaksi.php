<?php
require "koneksi.php";
require "auth.php";
wajib_akses("transaksi");
$menu=$pdo->query("
    SELECT m.id,m.nama_menu,m.harga,m.stok,m.gambar,m.kategori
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
    /*
     * Prioritas utama: foto yang memang tersimpan pada data produk.
     * Jangan menimpa foto database dengan tebakan dari potongan nama.
     */
    $path = trim((string)($item["gambar"] ?? ""));
    if ($path !== "") {
        $path = str_replace("\\", "/", $path);
        if (is_file(__DIR__ . "/" . $path)) {
            return $path;
        }
        // Jika database hanya menyimpan nama file, cari di folder menu.
        $namaFile = basename($path);
        if (is_file(__DIR__ . "/assets/menu/" . $namaFile)) {
            return "assets/menu/" . $namaFile;
        }
    }

    /*
     * Foto alternatif hanya untuk nama yang benar-benar spesifik.
     * Produk tanpa foto yang sesuai akan memakai placeholder, bukan foto salah.
     */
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
function fotoPOS($item) { return fotoMenu($item); }
function kategoriPOS($menu) {
    $nama=strtolower(trim($menu["nama_menu"]));
    if ($menu["kategori"]==="Kopi") return "Coffee";
    if (preg_match('/\\btea\\b|\\bteh\\b|lemon tea|lychee tea|peach tea|yuzu/',$nama)) return "Tea Series";
    if (preg_match('/milk|susu|milo|strawberry milk|taro/',$nama)) return "Milk Series";
    if ($menu["kategori"]==="Non-Kopi") return "Non-Coffee";
    if (preg_match('/croissant|cinnamon|brownies|pastry|waffle|pancake/',$nama)) return "Pastry";
    return "Food";
}
$kategoriPOS=array("Coffee"=>0,"Non-Coffee"=>0,"Tea Series"=>0,"Milk Series"=>0,"Food"=>0,"Pastry"=>0);
foreach($menu as $m){$k=kategoriPOS($m);$kategoriPOS[$k]++;}
$counts=array("Semua"=>count($menu))+$kategoriPOS;
require "header.php";
$featured=$pdo->query("
    SELECT m.id,m.nama_menu,m.harga,m.stok,m.gambar,m.kategori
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
?>
<section class="pos-screen">
 <section class="pos-center">
  <section class="pos-hero">
   <header class="hero-copy"><span class="hero-script">Menu Spesial</span><h1>Kopi Senja Signature</h1><p>Perpaduan espresso, susu segar,<br>dan gula aren khas Kedai Kopi Senja.</p><a href="#menuLengkap" class="hero-cta">Pesan Sekarang <b>→</b></a></header>
   <span class="hero-sticker">Best<br>Seller</span><span class="hero-pagination"><i></i><i></i><i></i></span>
  </section>
  <nav class="pos-categories" aria-label="Kategori menu">
   <button type="button" class="category-tile active" data-category="Semua"><span class="cat-icon">☕</span><span><b>Semua</b><small>Menu (<?php echo $counts["Semua"]; ?>)</small></span></button>
   <button type="button" class="category-tile" data-category="Coffee"><span class="cat-icon">♨</span><span><b>Coffee</b><small>(<?php echo $counts["Coffee"]; ?>)</small></span></button>
   <button type="button" class="category-tile" data-category="Non-Coffee"><span class="cat-icon">🥤</span><span><b>Non-Coffee</b><small>(<?php echo $counts["Non-Coffee"]; ?>)</small></span></button>
   <button type="button" class="category-tile" data-category="Tea Series"><span class="cat-icon">🍃</span><span><b>Tea Series</b><small>(<?php echo $counts["Tea Series"]; ?>)</small></span></button>
   <button type="button" class="category-tile" data-category="Milk Series"><span class="cat-icon">🥛</span><span><b>Milk Series</b><small>(<?php echo $counts["Milk Series"]; ?>)</small></span></button>
   <button type="button" class="category-tile" data-category="Food"><span class="cat-icon">🍔</span><span><b>Food</b><small>(<?php echo $counts["Food"]; ?>)</small></span></button>
   <button type="button" class="category-tile" data-category="Pastry"><span class="cat-icon">🥐</span><span><b>Pastry</b><small>(<?php echo $counts["Pastry"]; ?>)</small></span></button>
  </nav>
  <section class="recommended-section">
   <header class="pos-section-title"><h2><span>✦</span> Rekomendasi Hari Ini</h2><a href="#menuLengkap">Lihat Semua →</a></header>
   <section class="recommended-grid">
    <?php foreach($featured as $i=>$m): $img=fotoPOS($m); ?>
    <article class="recommend-card" style="--product-image:url('<?php echo aman($img); ?>')">
     <?php if ($img !== ""): ?>
     <img src="<?php echo aman($img); ?>" alt="<?php echo aman($m["nama_menu"]); ?>">
     <?php else: ?>
     <div class="pos-image-placeholder" aria-label="Foto belum tersedia"><span>☕</span></div>
     <?php endif; ?>
     <span class="recommend-badge badge-<?php echo $i+1; ?>"><?php echo $m["kategori"]==="Kopi"?'✦ Best Seller':($m["kategori"]==="Non-Kopi"?'✦ New':'♡ Favorit'); ?></span>
     <section class="recommend-info"><strong><?php echo aman($m["nama_menu"]); ?></strong><b><?php echo rupiah($m["harga"]); ?></b></section>
     <button type="button" class="add-product" data-add="<?php echo (int)$m["id"]; ?>" aria-label="Tambah <?php echo aman($m["nama_menu"]); ?>">＋</button>
    </article>
    <?php endforeach; ?>
    <?php if(!$featured): ?><div class="empty-menu">Belum ada menu tersedia. Tambahkan produk melalui menu Menu & Produk.</div><?php endif; ?>
   </section>
  </section>
  <section class="full-menu-section" id="menuLengkap">
   <header class="pos-section-title"><h2>▦ Menu Lengkap</h2><section class="sort-control"><label for="sortMenu">Urutkan:</label><select id="sortMenu"><option value="popular">Terpopuler</option><option value="name">Nama A–Z</option><option value="price-low">Harga terendah</option><option value="price-high">Harga tertinggi</option></select></section></header>
   <section class="pos-menu-grid" id="posMenuGrid">
    <?php foreach($menu as $i=>$m): $img=fotoPOS($m); ?>
    <article class="pos-product-card" data-id="<?php echo (int)$m["id"]; ?>" data-name="<?php echo aman(strtolower($m["nama_menu"])); ?>" data-category="<?php echo aman(kategoriPOS($m)); ?>" data-price="<?php echo (int)$m["harga"]; ?>" data-stock="<?php echo (int)$m["stok"]; ?>" data-image="<?php echo aman($img); ?>">
     <figure class="pos-product-photo">
      <?php if ($img !== ""): ?>
      <img src="<?php echo aman($img); ?>" alt="<?php echo aman($m["nama_menu"]); ?>" loading="lazy">
      <?php else: ?>
      <div class="pos-image-placeholder" aria-label="Foto belum tersedia"><span>☕</span></div>
      <?php endif; ?>
      <span><?php echo $m["kategori"]==="Kopi"?"COFFEE":($m["kategori"]==="Non-Kopi"?"NON-COFFEE":"FOOD"); ?></span>
     </figure>
     <section class="pos-product-info"><strong><?php echo aman($m["nama_menu"]); ?></strong><div><b><?php echo rupiah($m["harga"]); ?></b><button type="button" class="add-product" data-add="<?php echo (int)$m["id"]; ?>" aria-label="Tambah <?php echo aman($m["nama_menu"]); ?>">＋</button></div><small><?php echo (int)$m["stok"]; ?> tersedia</small></section>
    </article>
    <?php endforeach; ?>
   </section>
   <div class="empty-menu" id="emptySearch" hidden>Menu tidak ditemukan. Coba kata kunci lain.</div>
  </section>
 </section>
 <aside class="pos-cart-panel">
  <header class="cart-heading"><h2>🛒 Pesanan <span id="cartCount">0</span></h2><button type="button" id="clearCart" title="Kosongkan pesanan">🗑</button></header>
  <form id="checkoutForm" method="post" action="simpan_transaksi.php">
   <section class="cart-customer"><label for="namaPelanggan">Nama pelanggan</label><input id="namaPelanggan" name="nama_pelanggan" maxlength="100" placeholder="Nama pelanggan (opsional)"></section>
   <section class="cart-items" id="cartItems"><section class="cart-empty"><span>☕</span><strong>Pesanan masih kosong</strong><small>Pilih menu untuk mulai membuat pesanan.</small></section></section>
   <section class="cart-summary">
    <div><span>Subtotal</span><b id="cartSubtotal">Rp 0</b></div>
    <div class="discount-row"><label for="discountSelect">Diskon</label><select id="discountSelect" name="diskon_persen"><option value="0">0%</option><option value="5">5%</option><option value="10">10%</option><option value="15">15%</option></select><b id="cartDiscount">- Rp 0</b></div>
    <div class="cart-total"><span>Total</span><strong id="cartTotal">Rp 0</strong></div>
   </section>
   <input type="hidden" name="payment_method" id="paymentMethod" value="Tunai">
   <section class="payment-actions">
    <button type="button" class="pay-cash" data-payment="Tunai"><span>▣</span> Bayar Tunai</button>
    <button type="button" class="pay-qris" data-payment="QRIS"><span>▤</span> Bayar QRIS</button>
    <button type="button" class="save-order" id="saveOrder"><span>▱</span> Simpan Pesanan</button>
   </section>
   <p class="qris-note">QRIS saat ini dicatat sebagai metode pembayaran. Integrasi penyedia QRIS belum diaktifkan.</p>
  </form>
 </aside>
</section>
<script>
(function(){
 const cards=Array.from(document.querySelectorAll(".pos-product-card"));
 const cart={},cartItems=document.getElementById("cartItems"),search=document.getElementById("globalSearch");
 const rupiah=n=>"Rp "+Number(n||0).toLocaleString("id-ID");
 let activeCategory="Semua";
 function add(id){const card=cards.find(c=>Number(c.dataset.id)===Number(id));if(!card)return;const key=card.dataset.id;if(cart[key]){if(cart[key].qty>=Number(card.dataset.stock)){alert("Stok tidak mencukupi.");return;}cart[key].qty++;}else{cart[key]={id:key,name:card.querySelector(".pos-product-info strong").textContent,price:Number(card.dataset.price),stock:Number(card.dataset.stock),image:card.dataset.image,qty:1};}renderCart();}
 function renderCart(){let subtotal=0,count=0;const entries=Object.values(cart);if(!entries.length){cartItems.innerHTML='<section class="cart-empty"><span>☕</span><strong>Pesanan masih kosong</strong><small>Pilih menu untuk mulai membuat pesanan.</small></section>';}else{cartItems.innerHTML=entries.map(item=>{subtotal+=item.price*item.qty;count+=item.qty;return '<div class="cart-line">'+(item.image?'<img src="'+escapeHtml(item.image)+'" alt="">':'<span class="cart-image-placeholder">☕</span>')+'<section class="cart-line-name"><strong>'+escapeHtml(item.name)+'</strong><b>'+rupiah(item.price)+'</b></section><span class="qty-control"><button type="button" data-minus="'+item.id+'">−</button><span>'+item.qty+'</span><button type="button" data-plus="'+item.id+'">＋</button></span><input type="hidden" name="menu_id[]" value="'+item.id+'"><input type="hidden" name="jumlah[]" value="'+item.qty+'"></div>';}).join("");}
  const pct=Number(document.getElementById("discountSelect").value||0),discount=Math.round(subtotal*pct/100),total=subtotal-discount;
  document.getElementById("cartCount").textContent=count;document.getElementById("cartSubtotal").textContent=rupiah(subtotal);document.getElementById("cartDiscount").textContent="- "+rupiah(discount);document.getElementById("cartTotal").textContent=rupiah(total);
 }
 function escapeHtml(s){return String(s).replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;"}[c]));}
 document.addEventListener("click",e=>{const addBtn=e.target.closest("[data-add]");if(addBtn){add(addBtn.dataset.add);return;}const plus=e.target.closest("[data-plus]");if(plus){const x=cart[plus.dataset.plus];if(x&&x.qty<x.stock)x.qty++;else alert("Stok tidak mencukupi.");renderCart();return;}const minus=e.target.closest("[data-minus]");if(minus){const x=cart[minus.dataset.minus];if(x){x.qty--;if(x.qty<=0)delete cart[minus.dataset.minus];}renderCart();}});
 document.getElementById("clearCart").addEventListener("click",()=>{Object.keys(cart).forEach(k=>delete cart[k]);renderCart();});
 document.getElementById("discountSelect").addEventListener("change",renderCart);
 function filter(){const q=search.value.trim().toLowerCase();let visible=0;cards.forEach(c=>{const ok=(activeCategory==="Semua"||c.dataset.category===activeCategory)&&(!q||c.dataset.name.includes(q));c.hidden=!ok;if(ok)visible++;});document.getElementById("emptySearch").hidden=visible!==0;}
 document.querySelectorAll(".category-tile").forEach(b=>b.addEventListener("click",()=>{activeCategory=b.dataset.category;document.querySelectorAll(".category-tile").forEach(x=>x.classList.toggle("active",x===b));filter();}));
 search.addEventListener("input",filter);
 document.getElementById("sortMenu").addEventListener("change",e=>{const grid=document.getElementById("posMenuGrid");const sorted=cards.slice();if(e.target.value==="name")sorted.sort((a,b)=>a.dataset.name.localeCompare(b.dataset.name));if(e.target.value==="price-low")sorted.sort((a,b)=>Number(a.dataset.price)-Number(b.dataset.price));if(e.target.value==="price-high")sorted.sort((a,b)=>Number(b.dataset.price)-Number(a.dataset.price));if(e.target.value==="popular")sorted.sort((a,b)=>Number(a.dataset.id)-Number(b.dataset.id));sorted.forEach(c=>grid.appendChild(c));});
 document.getElementById("saveOrder").addEventListener("click",()=>submit("Simpan"));
 document.querySelectorAll("[data-payment]").forEach(b=>b.addEventListener("click",()=>submit(b.dataset.payment)));
 function submit(method){if(!Object.keys(cart).length){alert("Pilih minimal satu menu terlebih dahulu.");return;}const customer=document.getElementById("namaPelanggan");if(!customer.value.trim())customer.value="Pelanggan Umum";document.getElementById("paymentMethod").value=method==="Simpan"?"Tunai":method;document.getElementById("checkoutForm").submit();}
 document.addEventListener("keydown",e=>{if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==="k"){e.preventDefault();search.focus();}});
 document.getElementById("noticeBtn").addEventListener("click",()=>alert("Belum ada notifikasi baru."));
 document.getElementById("fullscreenBtn").addEventListener("click",()=>{if(!document.fullscreenElement){document.documentElement.requestFullscreen?.();}else{document.exitFullscreen?.();}});
 renderCart();
})();
</script>
<?php require "footer.php"; ?>
