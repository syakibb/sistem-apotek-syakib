<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Apotek Syakib</title>
    <link href="asset/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="asset/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <style>
        body { height: 100vh; display: flex; align-items: center; }
        .card { border: none; border-radius: 1rem; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15); }
        .btn-user { border-radius: 10rem; padding: 0.75rem 1rem; }
    </style>
</head>
<body class="bg-gradient-success">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h3 text-gray-900 mb-2">Apotek Syakib</h1>
                                <p class="mb-4">Silakan masuk untuk melanjutkan</p>
                            </div>
                            <form action="proses_login.php" method="POST" class="user">
                                <div class="form-group">
                                    <input type="text" name="username" class="form-control form-control-user" placeholder="Username" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" class="form-control form-control-user" placeholder="Password" required>
                                </div>
                                <button type="submit" class="btn btn-success btn-user btn-block">Login</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php 
    if(isset($_GET['pesan'])) {
        $pesan = $_GET['pesan'];
        if($pesan == 'password_salah') {
            echo "<script>Swal.fire('Gagal!', 'Password yang Anda masukkan salah.', 'error');</script>";
        } else if($pesan == 'user_tidak_ditemukan') {
            echo "<script>Swal.fire('Gagal!', 'Username tidak ditemukan.', 'error');</script>";
        } else if($pesan == 'logout_sukses') {
            echo "<script>Swal.fire('Berhasil!', 'Anda telah berhasil logout.', 'success');</script>";
        }
    }
    ?>
    </body>
</html>