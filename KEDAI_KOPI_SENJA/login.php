<?php
require "koneksi.php";
if (!empty($_SESSION["user_id"])) {
    if (($_SESSION["role"] ?? "") === "admin") header("Location: menu.php");
    elseif (($_SESSION["role"] ?? "") === "kasir") header("Location: transaksi.php");
    else header("Location: index.php");
    exit;
}
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? AND aktif=1 LIMIT 1");
    $stmt->execute(array($username));
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = (int)$user["id"];
        $_SESSION["nama"] = $user["nama"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];
        if ($user["role"] === "admin") { header("Location: menu.php"); }
        elseif ($user["role"] === "kasir") { header("Location: transaksi.php"); }
        else { header("Location: index.php"); }
        exit;
    }
    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | Kedai Kopi Senja</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css?v=loginfix2"><link rel="stylesheet" href="login-fix.css?v=loginfix2"></head>
<body class="graphic-login">
<section class="login-visual">
  <header class="login-topline"><span class="logo-disc">☕</span><span class="login-brand-name">KEDAI KOPI SENJA <small>MUHAMAD MEMI · NPM 2024804044</small></span><span class="open-label"><i></i> OPEN DAILY</span></header>
  <section class="login-copy">
    <span class="mini-kicker">THE SENJA EXPERIENCE.</span>
    <h1>A better<br><em>coffee ritual.</em></h1>
    <p>Ruang kerja Kedai Kopi Senja. Kelola menu, transaksi, dan setiap momen pelayanan dalam satu pengalaman.</p>
    <nav class="login-pills"><span>01 / COFFEE</span><span>02 / PEOPLE</span><span>03 / MOMENTS</span></nav>
  </section>
  <img class="login-hero-image" src="assets/coffee-hero.jpg" alt="Iced latte dengan biji kopi dan daun kopi">
  <footer class="login-bottomline"><span>EST. 2024</span><span>BREWED WITH CHARACTER <b>✳</b></span><span>TANGERANG · INDONESIA</span></footer>
</section>
<main class="login-panel">
  <section class="login-panel-inner">
    <p class="login-panel-label"><span>STAFF ACCESS</span><span>● SECURE LOGIN</span></p>
    <header class="login-heading">
      <div class="login-icon">↗</div>
      <span class="mini-kicker">WELCOME TO SENJA</span>
      <h2>Masuk ke<br><em>ruang kerja.</em></h2>
      <p>Gunakan akun yang sudah terdaftar untuk melanjutkan.</p>
    </header>
    <?php if($error): ?><div class="login-error"><?php echo aman($error); ?></div><?php endif; ?>
    <form method="post" class="graphic-login-form">
      <label>USERNAME<input type="text" name="username" placeholder="Masukkan username" required autofocus></label>
      <label>PASSWORD<input type="password" name="password" placeholder="Masukkan password" required></label>
      <button type="submit">MASUK KE DASHBOARD <span>↗</span></button>
    </form>
    <div class="login-help"><span class="help-icon">i</span> Pilih akun sesuai peran. Setiap peran memiliki hak akses berbeda.</div>
    <div class="login-role-title">AKSES BERDASARKAN PERAN</div>
    <nav class="login-role-list">
      <button type="button" class="login-role" data-user="owner"><span class="role-symbol">♛</span><span><strong>Owner</strong><small>Pimpinan · owner</small></span></button>
      <button type="button" class="login-role" data-user="admin"><span class="role-symbol">⚙</span><span><strong>Admin</strong><small>Kelola menu · admin</small></span></button>
      <button type="button" class="login-role" data-user="kasir"><span class="role-symbol">▣</span><span><strong>Kasir</strong><small>Transaksi · kasir</small></span></button>
    </nav>
    <footer class="login-panel-footer">KEDAI KOPI SENJA <span>—</span> MUHAMAD MEMI · NPM 2024804044</footer>
  </section>
</main>
<script>
document.querySelectorAll(".login-role").forEach(function(btn){
  btn.addEventListener("click",function(){
    document.querySelector('input[name="username"]').value=this.dataset.user;
    document.querySelector('input[name="password"]').focus();
    document.querySelectorAll(".login-role").forEach(function(x){x.classList.remove("selected");});
    this.classList.add("selected");
  });
});
</script>
</body></html>
