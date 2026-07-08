<?php
require_once '../config/Database.php';

$db = new Database();
$conn = $db->getConnection();

// Mengambil data profil perusahaan untuk kop surat
$result_profil = $conn->query("SELECT * FROM perusahaan LIMIT 1");
$profil = $result_profil->fetch_assoc();

// Mengambil data customer
$result_customer = $conn->query("SELECT * FROM customer");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Customer - <?= $profil['nama_apotek'] ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; margin: 0; padding: 20px; }
        .wrapper { width: 100%; margin: auto; }
        .header-table { width: 100%; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; text-align: center; }
        .header-table h2 { margin: 0; font-size: 20px; text-transform: uppercase; }
        .header-table p { margin: 5px 0 0 0; font-size: 12px; }
        
        .title-laporan { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 20px; text-transform: uppercase; }
        
        .main-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .main-table th, .main-table td { border: 1px solid #000; padding: 8px; text-align: left; }
        .main-table th { background-color: #f2f2f2; text-align: center; }
        
        .footer-section { width: 100%; margin-top: 30px; text-align: right; }
        .signature { display: inline-block; text-align: center; }
        
        @media print {
            body { padding: 0; }
        }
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

    <div class="title-laporan">Laporan Data Customer</div>

    <table class="main-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Customer</th>
                <th width="25%">Status Member</th> <th width="30%">Alamat Lengkap</th>
                <th width="15%">No. Telp</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while($row = $result_customer->fetch_assoc()) { ?>
            <tr>
                <td style="text-align: center;"><?= $no++ ?></td>
                <td><?= $row['nama_customer'] ?></td>
                <td><?= $row['status_member'] ?></td> 
                <td><?= $row['alamat'] ?></td>
                <td><?= $row['no_telp'] ?></td>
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
