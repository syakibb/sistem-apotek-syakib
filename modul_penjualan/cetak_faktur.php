<?php
require_once '../config/Database.php';
$db = new Database();
$conn = $db->getConnection();

$no_faktur = $_GET['no'];

// 1. Ambil data faktur & customer
$query = "SELECT f.*, c.nama_customer, c.status_member 
          FROM faktur f 
          JOIN customer c ON f.id_customer = c.id_customer 
          WHERE f.no_faktur = '$no_faktur'";
$faktur = $conn->query($query)->fetch_assoc();

// 2. Ambil profil perusahaan (No Izin, Email, Web, dll)
$profil = $conn->query("SELECT * FROM perusahaan LIMIT 1")->fetch_assoc();

// 3. Ambil detail barang
$items = $conn->query("SELECT d.*, p.nama_produk, p.price FROM detail_faktur d 
                       JOIN produk p ON d.id_produk = p.id_produk 
                       WHERE d.no_faktur = '$no_faktur'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Faktur Penjualan - <?= $no_faktur ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #000; margin: 0; padding: 20px; }
        .wrapper { width: 750px; margin: auto; border: 1px solid #ccc; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #000; margin-bottom: 20px; padding-bottom: 10px; }
        .header h2 { margin: 0; text-transform: uppercase; }
        .info-section { width: 100%; margin-bottom: 20px; }
        .info-section td { vertical-align: top; padding: 2px; }
        .main-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .main-table th { border-bottom: 1px solid #000; border-top: 1px solid #000; padding: 8px; text-align: left; }
        .main-table td { border-bottom: 1px solid #eee; padding: 8px; }
        .total-section { width: 350px; float: right; margin-top: 10px; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .signature-section { margin-top: 50px; width: 100%; display: flex; justify-content: space-between; }
        .sig-box { width: 40%; text-align: center; }
        @media print { body { padding: 0; } .wrapper { border: none; } }
    </style>
</head>
<body onload="window.print()">
<div class="wrapper">
    <div class="header">
        <h2><?= $profil['nama_apotek'] ?></h2>
        <p>No. Surat Izin Apotek: <?= $profil['no_izin'] ?></p>
        <p><?= $profil['alamat'] ?> | Telp: <?= $profil['no_telp'] ?></p>
        <p>Email: <?= $profil['email'] ?> | Website: <?= $profil['website'] ?></p>
    </div>

    <table class="info-section">
        <tr>
            <td><strong>No Faktur</strong></td><td>:</td><td><?= $faktur['no_faktur'] ?></td>
            <td><strong>Customer</strong></td><td>:</td><td><?= $faktur['nama_customer'] ?> (<?= $faktur['status_member'] ?>)</td>
        </tr>
        <tr>
            <td><strong>Tanggal</strong></td><td>:</td><td><?= $faktur['tgl_faktur'] ?></td>
            <td><strong>Metode Bayar</strong></td><td>:</td><td><?= $faktur['metode_pembayaran'] ?></td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $gross_total = 0;
            while($d = $items->fetch_assoc()) { 
                $gross_total += $d['subtotal'];
            ?>
            <tr>
                <td><?= $d['nama_produk'] ?></td>
                <td><?= $d['qty'] ?></td>
                <td>Rp <?= number_format($d['price'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row"><span><strong>Total (Harga Normal):</strong></span> <span>Rp <?= number_format($gross_total, 0, ',', '.') ?></span></div>
        <?php 
        $diskon = ($faktur['status_member'] == 'Member') ? ($gross_total * 0.05) : 0;
        ?>
        <div class="total-row"><span><strong>Diskon (Member 5%):</strong></span> <span>Rp <?= number_format($diskon, 0, ',', '.') ?></span></div>
        <div class="total-row" style="border-top: 1px solid #000; padding-top: 5px; font-size: 14px; font-weight: bold;">
            <span>Grand Total:</span> <span>Rp <?= number_format($gross_total - $diskon, 0, ',', '.') ?></span>
        </div>
    </div>

    <div style="clear: both;"></div>

    <div class="signature-section">
        <div class="sig-box">
            <p>Penerima / Pembeli</p>
            <br><br><br>
            <p>( ........................ )</p>
        </div>
        <div class="sig-box">
            <p><?= date('d F Y') ?></p>
            <p>Apoteker</p>
            <br><br><br>
            <p>( <?= $profil['nama_apoteker'] ?> )</p>
        </div>
    </div>
</div>
</body>
</html>
