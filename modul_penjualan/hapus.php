<?php
require_once '../config/Database.php';
$db = new Database();
$conn = $db->getConnection();

$no_faktur = $_GET['no'];

// 1. Ambil semua produk di detail faktur ini untuk mengembalikan stok
$items = $conn->query("SELECT id_produk, qty FROM detail_faktur WHERE no_faktur = '$no_faktur'");

while ($item = $items->fetch_assoc()) {
    $id_produk = $item['id_produk'];
    $qty = $item['qty'];

    // Update stok: tambah kembali stok yang tadi berkurang
    $conn->query("UPDATE produk SET stock = stock + $qty WHERE id_produk = $id_produk");
}

// 2. Hapus faktur (Data detail akan ikut terhapus otomatis karena CASCADE)
$conn->query("DELETE FROM faktur WHERE no_faktur = '$no_faktur'");

// 3. Kembali ke halaman penjualan
header("Location: index.php?pesan=hapus");
exit();
?>
