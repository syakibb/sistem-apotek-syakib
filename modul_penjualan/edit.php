<?php 
include '../includes/header.php'; 
$db = new Database();
$conn = $db->getConnection();

$no_faktur = $_GET['no'];
// Ambil data header faktur
$faktur = $conn->query("SELECT * FROM faktur WHERE no_faktur = '$no_faktur'")->fetch_assoc();
// Ambil data detail produk
$details = $conn->query("SELECT * FROM detail_faktur WHERE no_faktur = '$no_faktur'");
?>

<h1 class="h3 mb-4 text-gray-800">Edit Transaksi: <?= $no_faktur ?></h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="no_faktur" value="<?= $faktur['no_faktur'] ?>">
            
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Customer</label>
                    <select name="id_customer" class="form-control" required>
                        <?php 
                        $cust = $conn->query("SELECT * FROM customer");
                        while($c = $cust->fetch_assoc()) {
                            $selected = ($c['id_customer'] == $faktur['id_customer']) ? 'selected' : '';
                            echo "<option value='".$c['id_customer']."' $selected>".$c['nama_customer']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-6 form-group">
                    <label>Metode Pembayaran</label>
                    <select name="metode_pembayaran" class="form-control" required>
                        <option value="Tunai" <?= ($faktur['metode_pembayaran'] == 'Tunai') ? 'selected' : '' ?>>Tunai</option>
                        <option value="QRIS" <?= ($faktur['metode_pembayaran'] == 'QRIS') ? 'selected' : '' ?>>QRIS</option>
                        <option value="Transfer" <?= ($faktur['metode_pembayaran'] == 'Transfer') ? 'selected' : '' ?>>Transfer</option>
                        <option value="Kartu Debit" <?= ($faktur['metode_pembayaran'] == 'Kartu Debit') ? 'selected' : '' ?>>Kartu Debit</option>
                    </select>
                </div>
            </div>

            <h6>Daftar Produk:</h6>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="baris-produk">
                    <?php while($d = $details->fetch_assoc()) { ?>
                    <tr>
                        <td>
                            <select name="id_produk[]" class="form-control">
                                <?php 
                                $prod = $conn->query("SELECT * FROM produk");
                                while($p = $prod->fetch_assoc()) {
                                    $selected = ($p['id_produk'] == $d['id_produk']) ? 'selected' : '';
                                    echo "<option value='".$p['id_produk']."' $selected>".$p['nama_produk']."</option>";
                                }
                                ?>
                            </select>
                        </td>
                        <td><input type="number" name="qty[]" class="form-control" value="<?= $d['qty'] ?>" min="1" required></td>
                        <td><button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)">Hapus</button></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <button type="button" class="btn btn-primary mb-3" onclick="tambahBaris()">+ Tambah Produk</button>
            <br>
            <button type="submit" class="btn btn-info">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<script>
function tambahBaris() {
    let tbody = document.getElementById('baris-produk');
    let tr = tbody.rows[0].cloneNode(true);
    tbody.appendChild(tr);
}
function hapusBaris(btn) {
    let row = btn.parentNode.parentNode;
    if (document.getElementById('baris-produk').rows.length > 1) row.parentNode.removeChild(row);
    else alert("Minimal satu produk!");
}
</script>

<?php include '../includes/footer.php'; ?>
