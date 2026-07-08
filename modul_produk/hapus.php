<?php
require_once '../config/Database.php';

$db = new Database();
$conn = $db->getConnection();

$id = $_GET['id'];

$query = "DELETE FROM produk WHERE id_produk = '$id'";

if ($conn->query($query) === TRUE) {
    header("Location: index.php?pesan=hapus");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
