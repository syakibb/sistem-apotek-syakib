<?php 
include '../includes/header.php'; 
$db = new Database();
$conn = $db->getConnection();
?>

<h1 class="h3 mb-4 text-gray-800">Tambah Transaksi (Multi-Produk)</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="proses_tambah.php" method="POST">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>No Faktur</label>
                    <input type="text" name="no_faktur" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Metode Pembayaran</label>
                    <select name="metode_pembayaran" class="form-control" required>
                        <option value="Tunai">Tunai</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Transfer">Transfer</option>
                        <option value="Kartu Debit">Kartu Debit</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Customer</label>
                <select name="id_customer" class="form-control" required>
                    <?php 
                    $cust = $conn->query("SELECT * FROM customer");
                    while($c = $cust->fetch_assoc()) echo "<option value='".$c['id_customer']."'>".$c['nama_customer']."</option>";
                    ?>
                </select>
            </div>

            <hr>
            <h6>Daftar Produk:</h6>
            <table class="table table-bordered" id="tabel-produk">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="baris-produk">
                    <tr>
                        <td>
                            <select name="id_produk[]" class="form-control" required>
                                <?php 
                                $prod = $conn->query("SELECT * FROM produk WHERE stock > 0");
                                while($p = $prod->fetch_assoc()) echo "<option value='".$p['id_produk']."'>".$p['nama_produk']." (Stok: ".$p['stock'].")</option>";
                                ?>
                            </select>
                        </td>
                        <td><input type="number" name="qty[]" class="form-control" value="1" min="1" required></td>
                        <td><button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)">Hapus</button></td>
                    </tr>
                </tbody>
            </table>
            <button type="button" class="btn btn-primary mb-3" onclick="tambahBaris()">+ Tambah Produk</button>
            <br>
            <button type="submit" class="btn btn-success">Simpan Transaksi</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<script>
// Script untuk menambah baris produk
function tambahBaris() {
    let tbody = document.getElementById('baris-produk');
    let tr = tbody.rows[0].cloneNode(true);
    tbody.appendChild(tr);
}

// Script untuk menghapus baris
function hapusBaris(btn) {
    let row = btn.parentNode.parentNode;
    if (document.getElementById('baris-produk').rows.length > 1) {
        row.parentNode.removeChild(row);
    } else {
        alert("Minimal satu produk harus dipilih!");
    }
}
</script>

<?php include '../includes/footer.php'; ?>
