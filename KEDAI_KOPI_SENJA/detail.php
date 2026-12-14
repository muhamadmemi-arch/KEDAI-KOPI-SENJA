<?php
require "koneksi.php";
require "auth.php";
wajib_login();

date_default_timezone_set("Asia/Jakarta");
$pdo->exec("SET time_zone = '+07:00'");

$id=(int)($_GET["id"] ?? 0);

$stmt=$pdo->prepare("SELECT t.*,u.nama AS nama_kasir FROM transaksi t LEFT JOIN users u ON t.user_id=u.id WHERE t.id=?");
$stmt->execute(array($id));
$t=$stmt->fetch();

if(!$t) die("Transaksi tidak ditemukan.");

if(peran()!=="owner" && (int)$t["user_id"] !== (int)$_SESSION["user_id"]) {
    http_response_code(403);
    die("Akses nota ini ditolak.");
}

$stmt=$pdo->prepare("SELECT d.*,m.nama_menu FROM detail_transaksi d JOIN menu m ON d.menu_id=m.id WHERE d.transaksi_id=?");
$stmt->execute(array($id));
$detail=$stmt->fetchAll();

require "header.php";
?>

<style>
/* Tampilan cetak: hanya bagian struk yang dicetak */
@media print {
    @page {
        size: 80mm auto;
        margin: 4mm;
    }

    html, body {
        width: 80mm !important;
        min-width: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
    }

    body * {
        visibility: hidden !important;
    }

    .struk, .struk * {
        visibility: visible !important;
    }

    .struk {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 72mm !important;
        max-width: 72mm !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: #fff !important;
        color: #000 !important;
        font-size: 10pt !important;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }

    .struk table {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    .struk tr, .struk td, .struk th {
        color: #000 !important;
        background: #fff !important;
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }

    .aksi-struk, .no-cetak, .sidebar, .topbar, .footer,
    .judul-halaman {
        display: none !important;
    }
}
</style>

<h2 class="judul-halaman">Nota Transaksi</h2>

<section class="struk">
    <div class="struk-header">
        <h3>KEDAI KOPI SENJA</h3>
        <p>Terima Kasih Telah Berkunjung</p>
    </div>

    <div class="garis"></div>

    <table class="info-struk">
        <tr>
            <td>No. Nota</td>
            <td>:</td>
            <td><?php echo aman($t["kode_transaksi"]); ?></td>
        </tr>

        <tr>
            <td>Pelanggan</td>
            <td>:</td>
            <td><?php echo aman($t["nama_pelanggan"]); ?></td>
        </tr>

        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>
                <?php
                echo date("d-m-Y H:i:s", strtotime($t["tanggal_transaksi"]));
                ?> WIB
            </td>
        </tr>

        <tr>
            <td>Kasir</td>
            <td>:</td>
            <td>
                <?php echo aman($t["nama_kasir"] ?: "MUHAMAD MEMI"); ?>
                · NPM 2024804044
            </td>
        </tr>
    </table>

    <div class="garis"></div>

    <table class="item-struk">
        <?php foreach($detail as $d): ?>
        <tr>
            <td colspan="2" class="nama-item">
                <?php echo aman($d["nama_menu"]); ?>
            </td>
        </tr>

        <tr>
            <td>
                <?php echo (int)$d["jumlah"]; ?>
                x <?php echo rupiah($d["harga_satuan"]); ?>
            </td>

            <td class="kanan">
                <?php echo rupiah($d["subtotal"]); ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="garis"></div>

    <table class="total-struk">
        <?php if(isset($t["diskon"]) && (int)$t["diskon"]>0): ?>
        <tr>
            <th>DISKON</th>
            <th class="kanan">
                - <?php echo rupiah($t["diskon"]); ?>
            </th>
        </tr>
        <?php endif; ?>

        <tr>
            <th>METODE BAYAR</th>
            <th class="kanan">
                <?php echo aman($t["payment_method"] ?? "Tunai"); ?>
            </th>
        </tr>

        <tr>
            <th>TOTAL BELANJA</th>
            <th class="kanan">
                <?php echo rupiah($t["total_bayar"]); ?>
            </th>
        </tr>
    </table>

    <div class="garis"></div>

    <div class="pesan-struk">
        <p>Terima Kasih -</p>
        <p>Selamat Menikmati</p>
        <p>-- Kedai Kopi Senja --</p>
    </div>
</section>

<div class="aksi-struk no-cetak">
    <button onclick="window.print()">Cetak Struk</button>
    <a class="tombol" href="transaksi.php">Kembali ke Transaksi</a>
    <a href="riwayat.php">Kembali ke Riwayat</a>
</div>

<?php require "footer.php"; ?>