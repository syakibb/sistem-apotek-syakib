<?php include '../includes/header.php'; ?>

<h1 class="h3 mb-4 text-gray-800">Tambah Data Customer</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="proses_tambah.php" method="POST">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Nama Customer</label>
                    <input type="text" name="nama_customer" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Status Member</label>
                    <select name="status_member" class="form-control" required>
                        <option value="Bukan Member">Bukan Member</option>
                        <option value="Member">Member</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label>No. Telp / WhatsApp</label>
                <input type="text" name="no_telp" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-success">Simpan Data</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
