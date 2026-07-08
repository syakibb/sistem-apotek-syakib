<?php
require_once '../config/Database.php';

$db = new Database();
$conn = $db->getConnection();

$id = $_GET['id'];

// Proses hapus data berdasarkan id_customer
$query = "DELETE FROM customer WHERE id_customer = '$id'";

if ($conn->query($query) === TRUE) {
    // Alihkan kembali dengan membawa parameter pesan hapus
    header("Location: index.php?pesan=hapus");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
