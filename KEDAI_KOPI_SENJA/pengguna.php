<?php
require "koneksi.php";
require "auth.php";
wajib_akses("pengguna");
$users=$pdo->query("SELECT id,nama,username,role,aktif,dibuat_pada FROM users ORDER BY id")->fetchAll();
$counts=array("owner"=>0,"admin"=>0,"kasir"=>0);
foreach($users as $u){if(isset($counts[$u["role"]]))$counts[$u["role"]]++;}
require "header.php";
?>
<section class="people-hero">
 <div><span class="eyebrow">SENJA / ACCESS INTELLIGENCE</span><h1>People &<br><em>permissions.</em></h1><p>Kelola identitas, peran, dan akses sistem dengan kontrol yang jelas untuk setiap anggota tim.</p><span class="people-hero-foot">IDENTITY MANAGEMENT · 2026</span></div>
 <div class="people-hero-art"><div class="people-art-circle"></div><div class="people-art-card"><span>TEAM ACCESS</span><strong><?php echo count($users); ?></strong><small>REGISTERED ACCOUNTS</small><div class="people-art-bars"><i></i><i></i><i></i><i></i><i></i></div></div><b>KS / 01</b></div>
</section>
<section class="people-metrics">
 <article><span>01 / OWNER</span><strong><?php echo $counts["owner"]; ?></strong><small>Full access</small></article>
 <article><span>02 / ADMIN</span><strong><?php echo $counts["admin"]; ?></strong><small>Catalog control</small></article>
 <article><span>03 / CASHIER</span><strong><?php echo $counts["kasir"]; ?></strong><small>Point of sale</small></article>
 <article class="people-total"><span>TEAM DIRECTORY</span><strong><?php echo count($users); ?></strong><small>Total akun terdaftar</small></article>
</section>
<section class="people-workspace">
 <div class="people-form-panel">
  <div class="people-panel-heading"><span class="eyebrow">CREATE NEW PROFILE</span><h2>Tambah anggota</h2><p>Buat kredensial baru dan tentukan hak aksesnya.</p></div>
  <form method="post" action="pengguna_simpan.php" class="people-form">
   <div class="fixed-identity"><span>IDENTITAS PEMILIK AKUN</span><strong>MUHAMAD MEMI</strong><small>NPM 2024804044</small></div>
   <label>Username<input type="text" name="username" maxlength="50" required placeholder="Contoh: kasir.sore"></label>
   <label>Password awal<input type="password" name="password" minlength="8" required placeholder="Minimal 8 karakter"></label>
   <label>Peran sistem<select name="role" required><option value="kasir">Kasir — Point of Sale</option><option value="admin">Admin — Catalog Management</option><option value="owner">Owner — Full Access</option></select></label>
   <button class="people-submit" type="submit">Buat akun baru <span>↗</span></button>
  </form>
 </div>
 <div class="people-directory">
  <div class="people-panel-heading"><span class="eyebrow">ACTIVE WORKFORCE</span><h2>Direktori akun</h2><p>Seluruh akun menggunakan identitas institusi yang sama dengan izin berbeda.</p></div>
  <div class="people-list">
  <?php foreach($users as $u): $r=$u["role"]; $desc=$r==="owner"?"Full system access":($r==="admin"?"Catalog & product control":"Transactions & checkout"); ?>
   <article class="people-row">
    <div class="people-avatar"><?php echo strtoupper(substr($r,0,1)); ?></div>
    <div class="people-row-main"><strong>MUHAMAD MEMI</strong><span><?php echo aman($u["username"]); ?> · NPM 2024804044</span><small><?php echo $desc; ?></small></div>
    <div class="people-row-side"><span class="role-pill role-<?php echo aman($r); ?>"><?php echo strtoupper(aman($r)); ?></span><small><?php echo $u["aktif"]?"● ACTIVE":"○ INACTIVE"; ?></small></div>
   </article>
  <?php endforeach; ?>
  </div>
 </div>
</section>
<?php require "footer.php"; ?>
