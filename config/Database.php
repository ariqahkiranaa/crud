<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "smk1tuban"; // Hapus 'db_' agar sesuai terminal kamu

    public function connect() {
        // Menambahkan error reporting untuk memudahkan debug
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
            return $conn;
        } catch (mysqli_sql_exception $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }
}
?>