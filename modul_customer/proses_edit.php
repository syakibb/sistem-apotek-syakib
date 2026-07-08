<?php
require_once '../config/Database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new Database();
    $conn = $db->getConnection();

    $id = $_POST['id_customer'];
    $nama_customer = $_POST['nama_customer'];
    $status_member = $_POST['status_member'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];

    // Update query untuk menggunakan status_member
    $query = "UPDATE customer SET 
                nama_customer = '$nama_customer', 
                status_member = '$status_member', 
                alamat = '$alamat', 
                no_telp = '$no_telp' 
              WHERE id_customer = '$id'";

    if ($conn->query($query) === TRUE) {
        header("Location: index.php?pesan=edit");
        exit();
    } else {
        echo "Error: " . $query . "<br>" . $conn->error;
    }
}
?>
