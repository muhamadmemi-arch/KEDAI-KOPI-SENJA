<?php
require "koneksi.php";
require "auth.php";
wajib_akses("transaksi");
$nama=trim($_POST["nama_pelanggan"] ?? "Pelanggan Umum");
$payment=($_POST["payment_method"] ?? "Tunai")==="QRIS" ? "QRIS" : "Tunai";
$diskonPersen=(int)($_POST["diskon_persen"] ?? 0);
if (!in_array($diskonPersen,array(0,5,10,15),true)) $diskonPersen=0;
$menu_ids=$_POST["menu_id"] ?? array();
$jumlahs=$_POST["jumlah"] ?? array();
if ($nama==="" || !is_array($menu_ids) || count($menu_ids)<1 || count($menu_ids)!==count($jumlahs)) {
    $_SESSION["pesan"]="Data transaksi belum lengkap.";
    header("Location: transaksi.php"); exit;
}
try {
    $pdo->beginTransaction();
    $items=array();
    $total=0;
    $cek=$pdo->prepare("SELECT id,nama_menu,harga,stok FROM menu WHERE id=? FOR UPDATE");
    foreach ($menu_ids as $i=>$menu_id) {
        $mid=(int)$menu_id; $qty=(int)$jumlahs[$i];
        if ($mid<1 || $qty<1) throw new Exception("Menu atau jumlah tidak valid.");
        $cek->execute(array($mid));
        $m=$cek->fetch();
        if (!$m) throw new Exception("Menu tidak ditemukan.");
        if ($qty>$m["stok"]) throw new Exception("Stok ".$m["nama_menu"]." tidak mencukupi. Transaksi dibatalkan.");
        if (!isset($items[$mid])) {
            $items[$mid]=array("menu"=>$m,"jumlah"=>0);
        }
        $items[$mid]["jumlah"] += $qty;
    }
    foreach ($items as $item) {
        if ($item["jumlah"]>$item["menu"]["stok"]) throw new Exception("Jumlah pesanan ".$item["menu"]["nama_menu"]." melebihi stok. Transaksi dibatalkan.");
    }
    foreach ($items as $item) $total += (int)$item["menu"]["harga"] * $item["jumlah"];
    $diskon=(int)round($total*$diskonPersen/100);
    $totalBayar=$total-$diskon;
    $kode="TRX-".date("Ymd")."-".strtoupper(bin2hex(random_bytes(3)));
    $ins=$pdo->prepare("INSERT INTO transaksi (user_id,kode_transaksi,nama_pelanggan,total_bayar,diskon,payment_method,tanggal_transaksi) VALUES (?,?,?,?,?,?,NOW())");
    $ins->execute(array((int)$_SESSION["user_id"],$kode,$nama,$totalBayar,$diskon,$payment));
    $transaksi_id=$pdo->lastInsertId();
    $detail=$pdo->prepare("INSERT INTO detail_transaksi (transaksi_id,menu_id,harga_satuan,jumlah,subtotal) VALUES (?,?,?,?,?)");
    $kurang=$pdo->prepare("UPDATE menu SET stok=stok-? WHERE id=?");
    foreach ($items as $mid=>$item) {
        $harga=(int)$item["menu"]["harga"]; $qty=(int)$item["jumlah"];
        $detail->execute(array($transaksi_id,$mid,$harga,$qty,$harga*$qty));
        $kurang->execute(array($qty,$mid));
    }
    $pdo->commit();
    header("Location: detail.php?id=".$transaksi_id); exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $_SESSION["pesan"]=$e->getMessage();
    header("Location: transaksi.php"); exit;
}
