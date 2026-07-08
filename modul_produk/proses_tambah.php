<?php
require_once '../config/Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new Database();
    $conn = $db->getConnection();

    $nama = $_POST['nama_produk'];
    $jenis = $_POST['jenis'];
    $satuan = $_POST['satuan'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $batch = $_POST['batch'];
    $ed = $_POST['ed'];

    $query = "INSERT INTO produk (nama_produk, jenis, satuan, price, stock, batch, ed) 
              VALUES ('$nama', '$jenis', '$satuan', '$price', '$stock', '$batch', '$ed')";

    if ($conn->query($query) === TRUE) {
        header("Location: index.php?pesan=tambah");
        exit();
    } else {
        echo "Error: " . $query . "<br>" . $conn->error;
    }
}
?>
