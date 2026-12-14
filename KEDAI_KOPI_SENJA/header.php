<?php
require_once "auth.php";
wajib_login();
$halamanAktif = basename($_SERVER["PHP_SELF"]);
$roleLabel = array("owner"=>"Owner","admin"=>"Admin","kasir"=>"Kasir");
$homeLink = peran()==="admin" ? "menu.php" : (peran()==="kasir" ? "transaksi.php" : "index.php");
$isPOS = $halamanAktif === "transaksi.php";
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kedai Kopi Senja | <?php echo $isPOS ? "Kasir POS" : "Management"; ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css?v=senja20261213"><link rel="stylesheet" href="theme.css?v=senja20261213"></head><body class="<?php echo $isPOS?'pos-page ':''; ?>role-<?php echo aman(peran()); ?>"><section class="app-shell">
<aside class="sidebar">
<a class="brand" href="<?php echo $homeLink; ?>"><span class="brand-mark">☕</span><span><strong>Kedai Kopi Senja</strong><em>MUHAMAD MEMI</em><small class="brand-npm">NPM 2024804044</small></span></a>
<p class="nav-caption">SENJA WORKSPACE <span>✦</span></p><nav class="side-nav">
<?php if(boleh("transaksi")): ?><a class="<?php echo $isPOS?'active':''; ?>" href="transaksi.php"><span>🛒</span> Kasir (POS)</a><?php endif; ?>
<?php if(boleh("dashboard")): ?><a class="<?php echo $halamanAktif==='index.php'?'active':''; ?>" href="index.php"><span>▦</span> Dashboard</a><?php endif; ?>
<?php if(boleh("menu")): ?><a class="<?php echo in_array($halamanAktif,array('menu.php','menu_form.php'))?'active':''; ?>" href="menu.php"><span>☕</span> Menu & Produk</a><?php endif; ?>
<?php if(boleh("menu")): ?><a href="menu.php#kategori"><span>♧</span> Kategori</a><?php endif; ?>
<?php if(boleh("riwayat")): ?><a class="<?php echo $halamanAktif==='riwayat.php'?'active':''; ?>" href="riwayat.php"><span>▤</span> Transaksi</a><?php endif; ?>
<?php if(boleh("laporan")): ?><a class="<?php echo $halamanAktif==='laporan.php'?'active':''; ?>" href="laporan.php"><span>▥</span> Laporan</a><?php endif; ?>
<?php if(peran()==="owner"): ?><a class="<?php echo $halamanAktif==='pengguna.php'?'active':''; ?>" href="pengguna.php"><span>♙</span> Pengguna</a><?php endif; ?>
</nav>
<footer class="sidebar-bottom"><div class="profile-avatar"><?php echo strtoupper(substr($_SESSION["nama"],0,1)); ?></div>
<section class="profile-info"><strong><?php echo aman($_SESSION["nama"]); ?></strong><small><?php echo aman($roleLabel[peran()] ?? peran()); ?> · NPM 2024804044</small></section>
<a class="logout-link" href="logout.php" title="Keluar">↪</a></footer></aside>
<section class="main-area">
<?php if($isPOS): ?>
<header class="topbar pos-topbar">
<label class="global-search"><span>⌕</span><input id="globalSearch" type="search" placeholder="Cari menu, contoh: Cappuccino, Croissant..."><kbd>Ctrl + K</kbd></label>
<nav class="topbar-tools"><button type="button" class="icon-tool notification-tool" id="noticeBtn" title="Notifikasi">♧<i></i></button><button type="button" class="icon-tool" id="fullscreenBtn" title="Layar penuh">⛶</button><section class="profile-menu"><span class="profile-mini"><?php echo strtoupper(substr($_SESSION["nama"],0,1)); ?></span><span><strong><?php echo aman($_SESSION["nama"]); ?></strong><small><?php echo aman($roleLabel[peran()] ?? peran()); ?> · NPM 2024804044</small></span><a href="logout.php" title="Keluar">⌄</a></section></nav>
</header>
<?php else: ?>
<header class="topbar pos-topbar">
<label class="global-search"><span>⌕</span><input id="globalSearch" type="search" placeholder="Cari menu, contoh: Cappuccino, Croissant..."><kbd>Ctrl + K</kbd></label>
<nav class="topbar-tools"><button type="button" class="icon-tool notification-tool" id="noticeBtn" title="Notifikasi">♧<i></i></button><button type="button" class="icon-tool" id="fullscreenBtn" title="Layar penuh">⛶</button><section class="profile-menu"><span class="profile-mini"><?php echo strtoupper(substr($_SESSION["nama"],0,1)); ?></span><span><strong><?php echo aman($_SESSION["nama"]); ?></strong><small><?php echo aman($roleLabel[peran()] ?? peran()); ?> · NPM 2024804044</small></span><a href="logout.php" title="Keluar">⌄</a></section></nav>
</header>
<?php endif; ?>
<main class="content"><?php if(!empty($_SESSION["pesan"])): ?><div class="pesan"><?php echo aman($_SESSION["pesan"]); unset($_SESSION["pesan"]); ?></div><?php endif; ?>
