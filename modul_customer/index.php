<?php 
include '../includes/header.php'; 

$db = new Database();
$conn = $db->getConnection();
$result = $conn->query("SELECT * FROM customer");
?>

<h1 class="h3 mb-4 text-gray-800">Kelola Data Customer</h1>

<?php
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == "tambah") {
        echo '<div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle mr-2"></i><strong>Berhasil!</strong> Data customer baru telah ditambahkan.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
              </div>';
    } else if ($_GET['pesan'] == "edit") {
        echo '<div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-info-circle mr-2"></i><strong>Pembaruan Sukses!</strong> Data customer telah diperbarui.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
              </div>';
    } else if ($_GET['pesan'] == "hapus") {
        echo '<div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-trash-alt mr-2"></i><strong>Terhapus!</strong> Data customer telah dihapus dari sistem.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
              </div>';
    }
}
?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-success">Daftar Pelanggan Apotek</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <a href="tambah.php" class="btn btn-success mb-3">+ Tambah Customer</a>
            <a href="cetak.php" target="_blank" class="btn btn-secondary mb-3"><i class="fas fa-print"></i> Cetak Data</a>
            
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Customer</th>
                        <th>Status</th> <th>Alamat Lengkap</th>
                        <th>No. Telp</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_customer'] ?></td>
                        <td>
                            <?php if($row['status_member'] == 'Member'): ?>
                                <span class="badge badge-success">Member</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Bukan Member</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $row['alamat'] ?></td>
                        <td><?= $row['no_telp'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_customer'] ?>" class="btn btn-sm btn-info">Edit</a>
                            <a href="hapus.php?id=<?= $row['id_customer'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data pelanggan ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
