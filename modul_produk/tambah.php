<?php include '../includes/header.php'; ?>

<h1 class="h3 mb-4 text-gray-800">Tambah Data Produk</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="proses_tambah.php" method="POST">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Jenis</label>
                    <input type="text" name="jenis" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Satuan</label>
                    <input type="text" name="satuan" class="form-control" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 form-group">
                    <label>Harga</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Stok</label>
                    <input type="number" name="stock" class="form-control" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Batch</label>
                    <input type="text" name="batch" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label>Expired Date (ED)</label>
                <input type="date" name="ed" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan Data</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
