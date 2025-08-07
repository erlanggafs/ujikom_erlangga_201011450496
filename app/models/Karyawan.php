<?php
// app/models/Karyawan.php

class Karyawan {
    private $conn;
    private $table = 'karyawan'; // Nama tabel di database

    // Properti untuk operasi CRUD
    public $kode_karyawan;
    public $nama;
    public $alamat;
    public $jabatan;
    public $no_telp;
    public $email;
    public $no_rekening;
    public $rek_bank;
    public $id_perusahaan;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua data karyawan
   // Ambil semua data karyawan + nama perusahaan
    public function getAllWithPerusahaan() {
        $query = "
            SELECT k.*, p.nama AS nama_perusahaan
            FROM " . $this->table . " k
            LEFT JOIN perusahaan p ON k.id_perusahaan = p.id
            ORDER BY k.kode_karyawan DESC
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }   

    // Ambil satu karyawan berdasarkan kode
    public function getById($kode_karyawan) {
        $query = "SELECT * FROM " . $this->table . " WHERE kode_karyawan = :kode_karyawan LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':kode_karyawan', $kode_karyawan);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Tambah data karyawan baru
    public function create() {
        $query = "INSERT INTO " . $this->table . "
            (kode_karyawan, nama, alamat, jabatan, no_telp, email, no_rekening, rek_bank, id_perusahaan)
            VALUES
            (:kode_karyawan, :nama, :alamat, :jabatan, :no_telp, :email, :no_rekening, :rek_bank, :id_perusahaan)";
        
        $stmt = $this->conn->prepare($query);

        // Sanitasi input
        $this->kode_karyawan = htmlspecialchars(strip_tags($this->kode_karyawan));
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->alamat = htmlspecialchars(strip_tags($this->alamat));
        $this->jabatan = htmlspecialchars(strip_tags($this->jabatan));
        $this->no_telp = htmlspecialchars(strip_tags($this->no_telp));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->no_rekening = htmlspecialchars(strip_tags($this->no_rekening));
        $this->rek_bank = htmlspecialchars(strip_tags($this->rek_bank));
        $this->id_perusahaan = htmlspecialchars(strip_tags($this->id_perusahaan));

        // Binding data
        $stmt->bindParam(':kode_karyawan', $this->kode_karyawan);
        $stmt->bindParam(':nama', $this->nama);
        $stmt->bindParam(':alamat', $this->alamat);
        $stmt->bindParam(':jabatan', $this->jabatan);
        $stmt->bindParam(':no_telp', $this->no_telp);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':no_rekening', $this->no_rekening);
        $stmt->bindParam(':rek_bank', $this->rek_bank);
        $stmt->bindParam(':id_perusahaan', $this->id_perusahaan);

        return $stmt->execute();
    }

    // Update data karyawan
    public function update() {
        $query = "UPDATE " . $this->table . "
            SET
                nama = :nama,
                alamat = :alamat,
                jabatan = :jabatan,
                no_telp = :no_telp,
                email = :email,
                no_rekening = :no_rekening,
                rek_bank = :rek_bank,
                id_perusahaan = :id_perusahaan
            WHERE kode_karyawan = :kode_karyawan";

        $stmt = $this->conn->prepare($query);

        // Sanitasi input
        $this->kode_karyawan = htmlspecialchars(strip_tags($this->kode_karyawan));
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->alamat = htmlspecialchars(strip_tags($this->alamat));
        $this->jabatan = htmlspecialchars(strip_tags($this->jabatan));
        $this->no_telp = htmlspecialchars(strip_tags($this->no_telp));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->no_rekening = htmlspecialchars(strip_tags($this->no_rekening));
        $this->rek_bank = htmlspecialchars(strip_tags($this->rek_bank));
        $this->id_perusahaan = htmlspecialchars(strip_tags($this->id_perusahaan));

        // Binding data
        $stmt->bindParam(':kode_karyawan', $this->kode_karyawan);
        $stmt->bindParam(':nama', $this->nama);
        $stmt->bindParam(':alamat', $this->alamat);
        $stmt->bindParam(':jabatan', $this->jabatan);
        $stmt->bindParam(':no_telp', $this->no_telp);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':no_rekening', $this->no_rekening);
        $stmt->bindParam(':rek_bank', $this->rek_bank);
        $stmt->bindParam(':id_perusahaan', $this->id_perusahaan);

        return $stmt->execute();
    }

    // Hapus karyawan
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE kode_karyawan = :kode_karyawan";
        $stmt = $this->conn->prepare($query);

        $this->kode_karyawan = htmlspecialchars(strip_tags($this->kode_karyawan));
        $stmt->bindParam(':kode_karyawan', $this->kode_karyawan);

        return $stmt->execute();
    }
}
?>
