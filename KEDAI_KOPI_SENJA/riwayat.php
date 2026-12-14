<?php
require "koneksi.php";
require "auth.php";
wajib_akses("riwayat");
require "header.php";
$data=$pdo->query("SELECT t.*,u.nama AS nama_kasir FROM transaksi t LEFT JOIN users u ON t.user_id=u.id ORDER BY t.tanggal_transaksi DESC")->fetchAll();
?>
<h2>Riwayat Transaksi</h2>
<table>
<tr><th>No</th><th>Kode Transaksi</th><th>Pelanggan</th><th>Kasir</th><th>Total Bayar</th><th>Tanggal</th><th>Detail</th></tr>
<?php $no=1; foreach($data as $t): ?>
<tr>
<td><?php echo $no++; ?></td>
<td><?php echo aman($t["kode_transaksi"]); ?></td>
<td><?php echo aman($t["nama_pelanggan"]); ?></td><td><strong><?php echo aman($t["nama_kasir"] ?: "MUHAMAD MEMI"); ?></strong><br><small>NPM 2024804044</small></td>
<td><?php echo rupiah($t["total_bayar"]); ?></td>
<td><?php echo aman($t["tanggal_transaksi"]); ?></td>
<td><a href="detail.php?id=<?php echo $t["id"]; ?>">Lihat Detail</a></td>
</tr>
<?php endforeach; ?>
<?php if(!$data): ?><tr><td colspan="7">Belum ada transaksi.</td></tr><?php endif; ?>
</table>
<?php require "footer.php"; ?>
