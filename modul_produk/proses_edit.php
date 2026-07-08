<?php
require_once '../config/Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new Database();
    $conn = $db->getConnection();

    $id = $_POST['id_produk'];
    $nama = $_POST['nama_produk'];
    $jenis = $_POST['jenis'];
    $satuan = $_POST['satuan'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $batch = $_POST['batch'];
    $ed = $_POST['ed'];

    $query = "UPDATE produk SET 
                nama_produk = '$nama', 
                jenis = '$jenis', 
                satuan = '$satuan', 
                price = '$price', 
                stock = '$stock', 
                batch = '$batch', 
                ed = '$ed' 
              WHERE id_produk = '$id'";

    if ($conn->query($query) === TRUE) {
        header("Location: index.php?pesan=edit");
        exit();
    } else {
        echo "Error: " . $query . "<br>" . $conn->error;
    }
}
?>
