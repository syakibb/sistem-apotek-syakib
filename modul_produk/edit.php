<?php 
include '../includes/header.php'; 
$db = new Database();
$conn = $db->getConnection();

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM produk WHERE id_produk = $id")->fetch_assoc();
?>

<h1 class="h3 mb-4 text-gray-800">Edit Data Produk</h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id_produk" value="<?= $data['id_produk'] ?>">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" value="<?= $data['nama_produk'] ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Jenis</label>
                    <input type="text" name="jenis" class="form-control" value="<?= $data['jenis'] ?>" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Satuan</label>
                    <input type="text" name="satuan" class="form-control" value="<?= $data['satuan'] ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 form-group">
                    <label>Harga</label>
                    <input type="number" name="price" class="form-control" value="<?= $data['price'] ?>" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Stok</label>
                    <input type="number" name="stock" class="form-control" value="<?= $data['stock'] ?>" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Batch</label>
                    <input type="text" name="batch" class="form-control" value="<?= $data['batch'] ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Expired Date (ED)</label>
                <input type="date" name="ed" class="form-control" value="<?= $data['ed'] ?>" required>
            </div>
            <button type="submit" class="btn btn-info">Update Data</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
