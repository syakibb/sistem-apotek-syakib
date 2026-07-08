<?php
require_once '../config/Database.php';

$db = new Database();
$conn = $db->getConnection();

// Mengambil profil untuk kop surat
$result_profil = $conn->query("SELECT * FROM perusahaan LIMIT 1");
$profil = $result_profil->fetch_assoc();

// Mengambil data produk
$result_produk = $conn->query("SELECT * FROM produk ORDER BY nama_produk ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Produk - <?= $profil['nama_apotek'] ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #000; margin: 0; padding: 20px; }
        .wrapper { width: 100%; margin: auto; }
        .header-table { width: 100%; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; text-align: center; }
        .header-table h2 { margin: 0; font-size: 20px; text-transform: uppercase; }
        .header-table p { margin: 5px 0 0 0; font-size: 12px; }
        
        .title-laporan { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 20px; text-transform: uppercase; }
        
        .main-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .main-table th, .main-table td { border: 1px solid #000; padding: 6px; text-align: left; }
        .main-table th { background-color: #f2f2f2; text-align: center; }
        
        .footer-section { width: 100%; margin-top: 30px; text-align: right; }
        .signature { display: inline-block; text-align: center; }
        
        @media print { body { padding: 0; } }
    </style>
</head>
<body onload="window.print()">
<div class="wrapper">
    <div class="header-table">
        <h2><?= $profil['nama_apotek'] ?></h2>
        <p>No. Surat Izin Apotek: <?= $profil['no_izin'] ?></p>
        <p><?= $profil['alamat'] ?></p>
        <p>Telp: <?= $profil['no_telp'] ?> | Email: <?= $profil['email'] ?> | Web: <?= $profil['website'] ?></p>
    </div>

    <div class="title-laporan">Laporan Daftar Inventaris Produk</div>

    <table class="main-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Produk</th>
                <th width="10%">Satuan</th>
                <th width="15%">Batch</th>
                <th width="15%">Expired Date</th>
                <th width="15%">Harga</th>
                <th width="15%">Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while($row = $result_produk->fetch_assoc()) { ?>
            <tr>
                <td style="text-align: center;"><?= $no++ ?></td>
                <td><?= $row['nama_produk'] ?></td>
                <td><?= $row['satuan'] ?></td>
                <td><?= $row['batch'] ?></td>
                <td><?= $row['ed'] ?></td>
                <td style="text-align: right;">Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                <td style="text-align: center;"><?= $row['stock'] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="footer-section">
        <div class="signature">
            <p>Tangerang Selatan, <?= date('d F Y') ?></p>
            <br><br><br>
            <p><strong><?= $profil['nama_apoteker'] ?></strong></p>
            <p>Apoteker Pengelola Apotek</p>
        </div>
    </div>
</div>
</body>
</html>
