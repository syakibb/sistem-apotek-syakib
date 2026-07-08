<?php
require_once '../config/Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new Database();
    $conn = $db->getConnection();

    $id = $_POST['id_perusahaan'];
    $nama_apotek = $_POST['nama_apotek'];
    $no_izin = $_POST['no_izin'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];
    $email = $_POST['email'];
    $website = $_POST['website'];
    $nama_apoteker = $_POST['nama_apoteker'];
    $pemilik = $_POST['pemilik'];

    $query = "UPDATE perusahaan SET 
                nama_apotek = '$nama_apotek', 
                no_izin = '$no_izin',
                alamat = '$alamat', 
                no_telp = '$no_telp',
                email = '$email',
                website = '$website',
                nama_apoteker = '$nama_apoteker', 
                pemilik = '$pemilik' 
              WHERE id_perusahaan = '$id'";

    if ($conn->query($query) === TRUE) {
        header("Location: index.php?pesan=edit");
        exit();
    } else {
        echo "Error: " . $query . "<br>" . $conn->error;
    }
}
?>
