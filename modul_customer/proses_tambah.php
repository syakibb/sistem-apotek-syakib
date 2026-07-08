<?php
require_once '../config/Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new Database();
    $conn = $db->getConnection();

    $nama_customer = $_POST['nama_customer'];
    $status_member = $_POST['status_member'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];

    // Update query untuk menggunakan status_member
    $query = "INSERT INTO customer (nama_customer, status_member, alamat, no_telp) 
              VALUES ('$nama_customer', '$status_member', '$alamat', '$no_telp')";

    if ($conn->query($query) === TRUE) {
        header("Location: index.php?pesan=tambah");
        exit();
    } else {
        echo "Error: " . $query . "<br>" . $conn->error;
    }
}
?>
