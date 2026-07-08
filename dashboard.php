<?php 
// Memanggil header yang berisi Sidebar, CSS, dan Topbar
include 'includes/header.php'; 

// 1. INISIALISASI KONEKSI DATABASE
$db = new Database();
$conn = $db->getConnection();

// 2. MENGAMBIL DATA STATISTIK
$jml_produk = $conn->query("SELECT COUNT(*) as total FROM produk")->fetch_assoc()['total'];
$jml_customer = $conn->query("SELECT COUNT(*) as total FROM customer")->fetch_assoc()['total'];
$jml_penjualan = $conn->query("SELECT COUNT(*) as total FROM faktur")->fetch_assoc()['total'];

// Mengambil pendapatan hari ini
$tgl_hari_ini = date('Y-m-d');
$query_pendapatan = $conn->query("SELECT SUM(grand_total) as total FROM faktur WHERE tgl_faktur = '$tgl_hari_ini'")->fetch_assoc();
$pendapatan_hari_ini = $query_pendapatan['total'] ? $query_pendapatan['total'] : 0;
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'login_sukses') { ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Login Berhasil!',
        text: 'Selamat datang kembali, <?= $_SESSION["username"] ?? "" ?>!',
        timer: 2000,
        showConfirmButton: false
    });
</script>
<?php } ?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Beranda</h1>
</div>

<div class="card shadow mb-4 border-bottom-success">
    <div class="card-body">
        <h4 class="font-weight-bold text-success">Selamat datang di Sistem Faktur Apotek Syakib</h4>
        <p>Sistem ini dirancang untuk mengelola inventaris obat-obatan, alat kesehatan, serta mengelola transaksi farmasi secara terintegrasi dan akurat.</p>
        <p class="mb-0">Silakan gunakan menu navigasi di sebelah kiri untuk mengelola master data dan mencetak faktur penjualan kepada pelanggan.</p>
    </div>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Produk</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jml_produk ?> Item</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-pills fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Customer</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jml_customer ?> Orang</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Penjualan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jml_penjualan ?> Transaksi</div>
                    </div>
                    <div class="col-auto"><i class="fas fa-shopping-cart fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pendapatan Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($pendapatan_hari_ini, 0, ',', '.') ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-money-bill-wave fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Memanggil footer yang berisi script JS dan penutup tag HTML
include 'includes/footer.php'; 
?>
