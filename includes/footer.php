</div> </div> <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Apotek Syakib 2026</span>
                    </div>
                </div>
            </footer>
        </div> </div> <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

    <script src="<?= BASE_URL; ?>asset/vendor/jquery/jquery.min.js"></script>
    <script src="<?= BASE_URL; ?>asset/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="<?= BASE_URL; ?>asset/vendor/jquery-easing/jquery.easing.min.js"></script>

    <script src="<?= BASE_URL; ?>asset/js/sb-admin-2.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function confirmLogout(event) {
        event.preventDefault(); 
        
        Swal.fire({
            title: 'Yakin ingin keluar dari sistem?',
            text: "Sesi Anda akan diakhiri dan harus login kembali.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1cc88a', 
            cancelButtonColor: '#e74a3b',  
            confirmButtonText: 'Ya, Logout!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Gunakan BASE_URL agar proses logout memanggil file di folder utama
                window.location.href = '<?= BASE_URL; ?>logout.php';
            }
        });
    }
    </script>

</body>
</html>