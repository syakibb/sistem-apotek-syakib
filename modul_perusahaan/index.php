<?php 
include '../includes/header.php'; 

$db = new Database();
$conn = $db->getConnection();
// Mengambil data perusahaan pertama (id=1)
$result = $conn->query("SELECT * FROM perusahaan LIMIT 1");
$profil = $result->fetch_assoc();
?>

<h1 class="h3 mb-4 text-gray-800">Profil Apotek</h1>

<?php
if (isset($_GET['pesan']) && $_GET['pesan'] == "edit") {
    echo '<div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-info-circle mr-2"></i><strong>Pembaruan Sukses!</strong> Profil apotek telah diperbarui.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
          </div>';
}
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-success">Informasi Perusahaan</h6>
                <a href="edit.php" class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-edit fa-sm text-white-50"></i> Edit Profil</a>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Nama Apotek</th>
                        <td width="2%">:</td>
                        <td><strong><?= $profil['nama_apotek'] ?></strong></td>
                    </tr>
                    <tr>
                        <th>No. Surat Izin</th>
                        <td>:</td>
                        <td><?= $profil['no_izin'] ?></td>
                    </tr>
                    <tr>
                        <th>Alamat Lengkap</th>
                        <td>:</td>
                        <td><?= $profil['alamat'] ?></td>
                    </tr>
                    <tr>
                        <th>No. Telepon</th>
                        <td>:</td>
                        <td><?= $profil['no_telp'] ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>:</td>
                        <td><?= $profil['email'] ?></td>
                    </tr>
                    <tr>
                        <th>Website</th>
                        <td>:</td>
                        <td><?= $profil['website'] ?></td>
                    </tr>
                    <tr>
                        <th>Apoteker (APA)</th>
                        <td>:</td>
                        <td><?= $profil['nama_apoteker'] ?></td>
                    </tr>
                    <tr>
                        <th>Pemilik (PSA)</th>
                        <td>:</td>
                        <td><?= $profil['pemilik'] ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
