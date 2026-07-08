<?php 
include '../includes/header.php'; 

$db = new Database();
$conn = $db->getConnection();
$query = "SELECT * FROM produk";
$result = $conn->query($query);
?>

<h1 class="h3 mb-4 text-gray-800">Kelola Data Produk</h1>

<?php
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == "tambah") {
        echo '<div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-check-circle mr-2"></i><strong>Berhasil!</strong> Data produk baru telah ditambahkan.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
              </div>';
    } else if ($_GET['pesan'] == "edit") {
        echo '<div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-info-circle mr-2"></i><strong>Pembaruan Sukses!</strong> Data produk telah diperbarui.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
              </div>';
    } else if ($_GET['pesan'] == "hapus") {
        echo '<div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fas fa-trash-alt mr-2"></i><strong>Terhapus!</strong> Data produk telah dihapus dari inventaris.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
              </div>';
    }
}
?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-success">Daftar Inventaris Obat & Alkes</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <a href="tambah.php" class="btn btn-success mb-3">+ Tambah Produk</a>
            <a href="cetak.php" target="_blank" class="btn btn-secondary mb-3"><i class="fas fa-print"></i> Cetak Daftar Produk</a>

            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Satuan</th>
                        <th>Batch</th>
                        <th>ED</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama_produk'] ?></td>
                        <td><?= $row['satuan'] ?></td>
                        <td><?= $row['batch'] ?></td>
                        <td><?= $row['ed'] ?></td>
                        <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                        <td><?= $row['stock'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_produk'] ?>" class="btn btn-sm btn-info">Edit</a>
                            <a href="hapus.php?id=<?= $row['id_produk'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus obat ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
