<?php 
include '../includes/header.php'; 
require_once '../config/Database.php';

$db = new Database();
$conn = $db->getConnection();

// Tetap mengambil data id=1
$result = $conn->query("SELECT * FROM perusahaan LIMIT 1");
$data = $result->fetch_assoc();
?>

<h1 class="h3 mb-4 text-gray-800">Edit Profil Apotek</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id_perusahaan" value="<?= $data['id_perusahaan'] ?>">
            
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Nama Apotek</label>
                    <input type="text" name="nama_apotek" class="form-control" value="<?= $data['nama_apotek'] ?>" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>No. Surat Izin Apotek</label>
                    <input type="text" name="no_izin" class="form-control" value="<?= $data['no_izin'] ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" rows="3" required><?= $data['alamat'] ?></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-4 form-group">
                    <label>No. Telp</label>
                    <input type="text" name="no_telp" class="form-control" value="<?= $data['no_telp'] ?>" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>Website</label>
                    <input type="text" name="website" class="form-control" value="<?= $data['website'] ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Nama Apoteker (APA)</label>
                    <input type="text" name="nama_apoteker" class="form-control" value="<?= $data['nama_apoteker'] ?>" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Pemilik (PSA)</label>
                    <input type="text" name="pemilik" class="form-control" value="<?= $data['pemilik'] ?>" required>
                </div>
            </div>

            <button type="submit" class="btn btn-info">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
