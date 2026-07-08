<?php
/**
 * Class Database
 * Mengimplementasikan koneksi basis data menggunakan pendekatan OOP dengan ekstensi MySQLi.
 * Dibuat untuk memenuhi standar kompetensi J.620100.018.02 (OOP) dan J.620100.021.02 (Akses Basis Data).
 */
class Database {
    // Properti private untuk keamanan kredensial database
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db_name = "db_faktur_penjualan";
    public $conn;

    /**
     * Method untuk memulai dan mengembalikan koneksi ke database
     * Menerapkan error handling dasar (Debugging support)
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            // Instansiasi objek mysqli baru
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db_name);
            
            // Cek jika terjadi error saat koneksi
            if ($this->conn->connect_error) {
                throw new Exception("Koneksi Database Gagal: " . $this->conn->connect_error);
            }
        } catch (Exception $e) {
            // Menampilkan pesan error jika try gagal
            echo "Error: " . $e->getMessage();
        }
        
        return $this->conn;
    }
}
?>