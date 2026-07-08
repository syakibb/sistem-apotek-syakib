<?php 
include '../includes/header.php'; 
require_once '../config/Database.php';

$db = new Database();
$conn = $db->getConnection();

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM customer WHERE id_customer = '$id'");
$data = $result->fetch_assoc();
?>

<h1 class="h3 mb-4 text-gray-800">Edit Data Customer</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id_customer" value="<?= $data['id_customer'] ?>">
            
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Nama Customer</label>
                    <input type="text" name="nama_customer" class="form-control" value="<?= $data['nama_customer'] ?>" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>Status Member</label>
                    <select name="status_member" class="form-control" required>
                        <option value="Bukan Member" <?= $data['status_member'] == 'Bukan Member' ? 'selected' : '' ?>>Bukan Member</option>
                        <option value="Member" <?= $data['status_member'] == 'Member' ? 'selected' : '' ?>>Member</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" rows="3" required><?= $data['alamat'] ?></textarea>
            </div>
            
            <div class="form-group">
                <label>No. Telp / WhatsApp</label>
                <input type="text" name="no_telp" class="form-control" value="<?= $data['no_telp'] ?>" required>
            </div>
            
            <button type="submit" class="btn btn-info">Update Data</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
