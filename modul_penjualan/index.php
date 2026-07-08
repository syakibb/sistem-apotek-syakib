<?php 
include '../includes/header.php'; 
$db = new Database();
$conn = $db->getConnection();

// Query diperbarui: menambahkan c.status_member untuk kebutuhan pengecekan diskon
$query = "SELECT f.*, c.nama_customer, c.status_member 
          FROM faktur f 
          JOIN customer c ON f.id_customer = c.id_customer";
$result = $conn->query($query);
?>

<h1 class="h3 mb-4 text-gray-800">Kelola Data Penjualan</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-success">Daftar Transaksi</h6>
    </div>
    <div class="card-body">
        <a href="tambah.php" class="btn btn-success mb-3">+ Tambah Transaksi</a>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No Faktur</th>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Grand Total</th>
                        <th>Metode Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $data_faktur = [];
                    while($row = $result->fetch_assoc()) { $data_faktur[] = $row; }
                    
                    foreach($data_faktur as $row) { 
                        // --- TAMBAHAN LOGIKA PERHITUNGAN DINAMIS ---
                        $q_total = $conn->query("SELECT SUM(subtotal) as total FROM detail_faktur WHERE no_faktur = '".$row['no_faktur']."'")->fetch_assoc();
                        $gross_t = $q_total['total'] ? $q_total['total'] : 0;
                        $disc_t = ($row['status_member'] == 'Member') ? ($gross_t * 0.05) : 0;
                        $grand_t_dinamis = $gross_t - $disc_t;
                        // -------------------------------------------
                    ?>
                    <tr>
                        <td><?= $row['no_faktur'] ?></td>
                        <td><?= $row['tgl_faktur'] ?></td>
                        <td><?= $row['nama_customer'] ?></td>
                        
                        <!-- Panggil variabel $grand_t_dinamis, bukan $row['grand_total'] -->
                        <td>Rp <?= number_format($grand_t_dinamis, 0, ',', '.') ?></td>
                        
                        <td><span class="badge badge-primary"><?= $row['metode_pembayaran'] ?></span></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#detailModal<?= $row['no_faktur'] ?>">Detail</button>
                            <a href="edit.php?no=<?= $row['no_faktur'] ?>" class="btn btn-sm btn-info">Edit</a>
                            <a href="cetak_faktur.php?no=<?= $row['no_faktur'] ?>" class="btn btn-sm btn-secondary" target="_blank">Cetak</a>
                            <a href="hapus.php?no=<?= $row['no_faktur'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus transaksi ini? Stok akan dikembalikan!')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
// --- Bagian Modal Detail ---
foreach($data_faktur as $row) { ?>
<div class="modal fade" id="detailModal<?= $row['no_faktur'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Barang - <?= $row['no_faktur'] ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $gross_total = 0;
                        $detail = $conn->query("SELECT d.*, p.nama_produk FROM detail_faktur d 
                                                JOIN produk p ON d.id_produk = p.id_produk 
                                                WHERE d.no_faktur = '".$row['no_faktur']."'");
                        while($d = $detail->fetch_assoc()) {
                            $gross_total += $d['subtotal'];
                            echo "<tr>
                                    <td>".$d['nama_produk']."</td>
                                    <td>".$d['qty']."</td>
                                    <td>Rp ".number_format($d['subtotal'], 0, ',', '.')."</td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                    
                    <tfoot class="bg-light">
                        <?php
                        $status = $row['status_member']; 
                        $diskon = ($status == 'Member') ? ($gross_total * 0.05) : 0;
                        $grand_total = $gross_total - $diskon;
                        ?>
                        
                        <tr>
                            <td colspan="2" class="text-right font-weight-bold align-middle pt-3">Status Pelanggan:</td>
                            <td class="pt-3">
                                <?php if($status == 'Member'): ?>
                                    <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle"></i> Member</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary px-2 py-1">Bukan Member</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        
                        <tr>
                            <td colspan="2" class="text-right font-weight-bold">Total Harga:</td>
                            <td>Rp <?= number_format($gross_total, 0, ',', '.') ?></td>
                        </tr>
                        
                        <tr>
                            <td colspan="2" class="text-right font-weight-bold">Diskon Member (5%):</td>
                            <td class="text-danger">- Rp <?= number_format($diskon, 0, ',', '.') ?></td>
                        </tr>
                        
                        <tr>
                            <td colspan="2" class="text-right font-weight-bold text-success pb-3">Grand Total:</td>
                            <td class="font-weight-bold text-success pb-3" style="font-size: 1.1em;">Rp <?= number_format($grand_total, 0, ',', '.') ?></td>
                        </tr>
                    </tfoot>
                    
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<?php include '../includes/footer.php'; ?>
