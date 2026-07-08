<?php
require_once '../config/Database.php';
$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_faktur = $_POST['no_faktur'];
    $id_customer = $_POST['id_customer'];
    $metode = $_POST['metode_pembayaran'];
    $tgl = date('Y-m-d');

    // Ambil data array dari form
    $id_produks = $_POST['id_produk'];
    $qtys = $_POST['qty'];

    // 1. Hitung Subtotal & Grand Total Awal
    $grand_total = 0;
    for ($i = 0; $i < count($id_produks); $i++) {
        $id_p = $id_produks[$i];
        $qty = $qtys[$i];
        $p = $conn->query("SELECT price FROM produk WHERE id_produk = $id_p")->fetch_assoc();
        $grand_total += ($p['price'] * $qty);
    }

    // 2. Cek Status Member & Hitung Diskon
    $cust = $conn->query("SELECT status_member FROM customer WHERE id_customer = $id_customer")->fetch_assoc();
    $diskon = 0;
    if ($cust['status_member'] == 'Member') {
        $diskon = $grand_total * 0.05; // Diskon 5%
    }
    $final_total = $grand_total - $diskon;

    // 3. Simpan ke tabel faktur (Header)
    $conn->query("INSERT INTO faktur (no_faktur, tgl_faktur, id_customer, grand_total, metode_pembayaran) 
                  VALUES ('$no_faktur', '$tgl', $id_customer, $final_total, '$metode')");

    // 4. Simpan ke detail & Kurangi Stok
    for ($i = 0; $i < count($id_produks); $i++) {
        $id_p = $id_produks[$i];
        $qty = $qtys[$i];
        $p = $conn->query("SELECT price FROM produk WHERE id_produk = $id_p")->fetch_assoc();
        $subtotal = $p['price'] * $qty;

        $conn->query("INSERT INTO detail_faktur (no_faktur, id_produk, qty, subtotal) 
                      VALUES ('$no_faktur', $id_p, $qty, $subtotal)");

        $conn->query("UPDATE produk SET stock = stock - $qty WHERE id_produk = $id_p");
    }

    header("Location: index.php?pesan=tambah");
    exit();
}
?>
