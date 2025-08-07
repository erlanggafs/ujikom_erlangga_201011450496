<?php

class Database {
    // Properti untuk koneksi database
    private $host = 'localhost'; // Server database (localhost untuk pengembangan)
    private $db_name = 'db_hris_gaji'; // Nama database yang sudah dibuat
    private $username = 'root'; // Username default XAMPP/MAMP
    private $password = ''; 
    private $port = '3310';// Password default XAMPP/MAMP (kosong)
    private $conn; // Variabel untuk menyimpan objek koneksi PDO

    /**
     * Metode untuk mendapatkan koneksi database
     *
     * @return PDO|null Objek koneksi PDO jika berhasil, null jika gagal.
     */
    public function connect() {
        $this->conn = null; // Reset koneksi

        try {
            // String koneksi DSN (Data Source Name)
              $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            // Opsi tambahan untuk PDO
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Aktifkan error mode exception
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Set fetch mode ke associative array
                PDO::ATTR_EMULATE_PREPARES   => false, // Nonaktifkan emulated prepares untuk keamanan
                PDO::ATTR_PERSISTENT         => false // Nonaktifkan koneksi persisten
            ];

            // Membuat objek PDO baru
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);

            // Mengembalikan objek koneksi
            return $this->conn;

        } catch(PDOException $exception) {
            // Menangkap dan menampilkan pesan error jika koneksi gagal
            // Dalam lingkungan produksi, sebaiknya log error ini ke file dan tidak ditampilkan langsung ke user
            error_log("Database connection error: " . $exception->getMessage());
            echo "Terjadi kesalahan saat menghubungkan ke database. Silakan coba lagi nanti.";
            return null; // Kembalikan null jika koneksi gagal
        }
    }
}

?>