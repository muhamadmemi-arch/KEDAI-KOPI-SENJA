<?php
require "koneksi.php";
require "auth.php";
wajib_akses("pengguna");
$nama="MUHAMAD MEMI";
$username=trim($_POST["username"]??"");
$password=$_POST["password"]??"";
$role=$_POST["role"]??"";
if(!preg_match('/^[A-Za-z0-9._-]{3,50}$/',$username) || strlen($password)<8 || !in_array($role,array("owner","admin","kasir"),true)){
 $_SESSION["pesan"]="Data pengguna tidak valid. Username minimal 3 karakter dan password minimal 8 karakter.";
 header("Location: pengguna.php");exit;
}
try{
 $stmt=$pdo->prepare("INSERT INTO users(nama,username,password,role) VALUES(?,?,?,?)");
 $stmt->execute(array($nama,$username,password_hash($password,PASSWORD_DEFAULT),$role));
 $_SESSION["pesan"]="Akun pengguna berhasil dibuat.";
}catch(PDOException $e){$_SESSION["pesan"]="Username sudah digunakan atau akun gagal dibuat.";}
header("Location: pengguna.php");exit;
