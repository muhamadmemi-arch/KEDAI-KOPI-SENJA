<?php
require "koneksi.php";
require "auth.php";
wajib_akses("menu");
$id = (int)($_POST["id"] ?? 0);
$nama = trim($_POST["nama_menu"] ?? "");
$kategori = $_POST["kategori"] ?? "";
$harga = (int)($_POST["harga"] ?? -1);
$stok = (int)($_POST["stok"] ?? -1);
if ($nama==="" || !in_array($kategori,array("Kopi","Non-Kopi","Makanan"),true) || $harga<0 || $stok<0) {
    $_SESSION["pesan"]="Data menu tidak valid."; header("Location: menu.php"); exit;
}
$cekNama = $pdo->prepare(
    "SELECT id FROM menu
     WHERE LOWER(TRIM(nama_menu)) = LOWER(TRIM(?))
       AND id <> ?
     LIMIT 1"
);
$cekNama->execute(array($nama, $id));
if ($cekNama->fetch()) {
    $_SESSION["pesan"] = "Nama menu sudah ada. Gunakan nama yang berbeda.";
    header("Location: menu.php");
    exit;
}

$lama = "";
if($id>0){
    $q=$pdo->prepare("SELECT gambar FROM menu WHERE id=?");
    $q->execute(array($id));
    $record=$q->fetch();
    if (!$record) {
        $_SESSION["pesan"] = "Data menu tidak ditemukan.";
        header("Location: menu.php");
        exit;
    }
    $lama=(string)$record["gambar"];
}
$gambar=$lama;
if(isset($_FILES["gambar"]) && $_FILES["gambar"]["error"]!==UPLOAD_ERR_NO_FILE){
    if($_FILES["gambar"]["error"]!==UPLOAD_ERR_OK || $_FILES["gambar"]["size"]>2*1024*1024){$_SESSION["pesan"]="Upload gambar gagal atau ukuran melebihi 2 MB.";header("Location: menu.php");exit;}
    $info=getimagesize($_FILES["gambar"]["tmp_name"]);
    $mime=$info["mime"]??"";
    $ext=array("image/jpeg"=>"jpg","image/png"=>"png","image/webp"=>"webp");
    if(!isset($ext[$mime])){$_SESSION["pesan"]="Format gambar harus JPG, PNG, atau WEBP.";header("Location: menu.php");exit;}
    $folder=__DIR__."/uploads/menu";
    if(!is_dir($folder)) mkdir($folder,0775,true);
    $namaFile="menu_".date("YmdHis")."_".bin2hex(random_bytes(4)).".".$ext[$mime];
    if(!move_uploaded_file($_FILES["gambar"]["tmp_name"],$folder."/".$namaFile)){$_SESSION["pesan"]="Gambar tidak dapat disimpan.";header("Location: menu.php");exit;}
    $gambar="uploads/menu/".$namaFile;
}
if($id>0){
    $stmt=$pdo->prepare("UPDATE menu SET nama_menu=?,kategori=?,harga=?,stok=?,gambar=? WHERE id=?");
    $stmt->execute(array($nama,$kategori,$harga,$stok,$gambar,$id));
    $_SESSION["pesan"]="Menu berhasil diperbarui.";
}else{
    $stmt=$pdo->prepare("INSERT INTO menu (nama_menu,kategori,harga,stok,gambar) VALUES (?,?,?,?,?)");
    $stmt->execute(array($nama,$kategori,$harga,$stok,$gambar));
    $_SESSION["pesan"]="Menu berhasil ditambahkan.";
}
header("Location: menu.php");exit;
