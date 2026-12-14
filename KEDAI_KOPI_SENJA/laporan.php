<?php
require "koneksi.php";
require "auth.php";
wajib_akses("laporan");
require "header.php";
$tanggal_awal=$_GET["awal"] ?? date("Y-m-01");
$tanggal_akhir=$_GET["akhir"] ?? date("Y-m-d");
$stmt=$pdo->prepare("SELECT t.*, u.nama AS nama_kasir FROM transaksi t LEFT JOIN users u ON t.user_id=u.id WHERE DATE(t.tanggal_transaksi) BETWEEN ? AND ? ORDER BY t.tanggal_transaksi DESC");
$stmt->execute(array($tanggal_awal,$tanggal_akhir)); $data=$stmt->fetchAll();
$total=0; foreach($data as $t) $total+=(int)$t["total_bayar"];
?>
<h2>Laporan Penjualan</h2>
<form method="get">
<label>Tanggal Awal <input type="date" name="awal" value="<?php echo aman($tanggal_awal); ?>"></label>
<label>Tanggal Akhir <input type="date" name="akhir" value="<?php echo aman($tanggal_akhir); ?>"></label>
<button type="submit">Tampilkan</button>
</form>
<p><strong>Total omzet: <?php echo rupiah($total); ?></strong></p>
<table>
<tr><th>No</th><th>Kode Transaksi</th><th>Pelanggan</th><th>Kasir</th><th>Tanggal</th><th>Total Bayar</th></tr>
<?php $no=1; foreach($data as $t): ?>
<tr><td><?php echo $no++; ?></td><td><?php echo aman($t["kode_transaksi"]); ?></td><td><?php echo aman($t["nama_pelanggan"]); ?></td><td><?php echo aman($t["nama_kasir"] ?: "MUHAMAD MEMI"); ?> · NPM 2024804044</td><td><?php echo aman($t["tanggal_transaksi"]); ?></td><td><?php echo rupiah($t["total_bayar"]); ?></td></tr>
<?php endforeach; ?>
<?php if(!$data): ?><tr><td colspan="6">Tidak ada transaksi pada rentang tanggal ini.</td></tr><?php endif; ?>
</table>
<?php require "footer.php"; ?>
