<?php
require_once '../config/Database.php';
$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_faktur = $_POST['no_faktur'];
    $id_customer = $_POST['id_customer'];
    $metode = $_POST['metode_pembayaran'];
    
    // Data array produk baru
    $id_produks = $_POST['id_produk'];
    $qtys = $_POST['qty'];

    // 1. RESTORE STOCK: Kembalikan stok lama ke database
    $old_items = $conn->query("SELECT id_produk, qty FROM detail_faktur WHERE no_faktur = '$no_faktur'");
    while ($old = $old_items->fetch_assoc()) {
        $conn->query("UPDATE produk SET stock = stock + {$old['qty']} WHERE id_produk = {$old['id_produk']}");
    }

    // 2. DELETE DETAIL LAMA: Hapus detail faktur lama
    $conn->query("DELETE FROM detail_faktur WHERE no_faktur = '$no_faktur'");

    // 3. LOOPING BARU: Hitung total & Insert Detail baru & Kurangi stok baru
    $grand_total = 0;
    for ($i = 0; $i < count($id_produks); $i++) {
        $id_p = $id_produks[$i];
        $qty = $qtys[$i];
        
        $p = $conn->query("SELECT price FROM produk WHERE id_produk = $id_p")->fetch_assoc();
        $subtotal = $p['price'] * $qty;
        
        $grand_total += $subtotal;

        // Insert ke detail
        $conn->query("INSERT INTO detail_faktur (no_faktur, id_produk, qty, subtotal) 
                      VALUES ('$no_faktur', $id_p, $qty, $subtotal)");

        // Update stok produk
        $conn->query("UPDATE produk SET stock = stock - $qty WHERE id_produk = $id_p");
    }

    // 4. CEK DISKON MEMBER (Baru ditambahkan di sini)
    $cust = $conn->query("SELECT status_member FROM customer WHERE id_customer = $id_customer")->fetch_assoc();
    $diskon = ($cust['status_member'] == 'Member') ? ($grand_total * 0.05) : 0;
    $final_total = $grand_total - $diskon;

    // 5. UPDATE HEADER FAKTUR: Simpan dengan grand_total yang sudah dipotong diskon
    $conn->query("UPDATE faktur SET 
                  id_customer = '$id_customer', 
                  grand_total = '$final_total', 
                  metode_pembayaran = '$metode' 
                  WHERE no_faktur = '$no_faktur'");

    header("Location: index.php?pesan=edit");
    exit();
}
?>
