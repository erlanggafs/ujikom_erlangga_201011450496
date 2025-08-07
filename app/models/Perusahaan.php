<?php
// app/models/Perusahaan.php

class Perusahaan {
    private $conn;
    private $table = 'perusahaan';

    // Properti sesuai tabel
    public $id;
    public $nama;
    public $alamat;
    public $no_telepon;
    public $email;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua data perusahaan
    public function getAll() {
        $query = "SELECT id, nama, alamat, no_telepon, email
                  FROM " . $this->table . "
                  ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Ambil satu perusahaan berdasarkan ID
    public function getById($id) {
        $query = "SELECT id, nama, alamat, no_telepon, email
                  FROM " . $this->table . "
                  WHERE id = :id
                  LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Tambah perusahaan baru
    public function create() {
        $query = "INSERT INTO " . $this->table . " (nama, alamat, no_telepon, email)
                  VALUES (:nama, :alamat, :no_telepon, :email)";
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->alamat = htmlspecialchars(strip_tags($this->alamat));
        $this->no_telepon = htmlspecialchars(strip_tags($this->no_telepon));
        $this->email = htmlspecialchars(strip_tags($this->email));

        // Bind data
        $stmt->bindParam(':nama', $this->nama);
        $stmt->bindParam(':alamat', $this->alamat);
        $stmt->bindParam(':no_telepon', $this->no_telepon);
        $stmt->bindParam(':email', $this->email);

        return $stmt->execute();
    }

    // Update data perusahaan
    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET nama = :nama,
                      alamat = :alamat,
                      no_telepon = :no_telepon,
                      email = :email
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->nama = htmlspecialchars(strip_tags($this->nama));
        $this->alamat = htmlspecialchars(strip_tags($this->alamat));
        $this->no_telepon = htmlspecialchars(strip_tags($this->no_telepon));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind data
        $stmt->bindParam(':nama', $this->nama);
        $stmt->bindParam(':alamat', $this->alamat);
        $stmt->bindParam(':no_telepon', $this->no_telepon);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
    }

    // Hapus data perusahaan
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
    }
}
?>
