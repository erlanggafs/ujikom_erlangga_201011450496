<?php
class Penggajian {
    private $conn;
    private $table = 'slip_gaji';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua slip gaji + nama karyawan
    public function getAll() {
        $query = "
            SELECT sg.no_ref, sg.tgl, sg.total_gaji, k.nama AS nama_karyawan
            FROM slip_gaji sg
            LEFT JOIN karyawan k ON sg.kode_karyawan = k.kode_karyawan
            ORDER BY sg.tgl DESC
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil detail slip
    public function getDetail($no_ref) {
        $query = "
            SELECT dg.no_ket, kg.keterangan, kg.debitcredit, dg.nominal
            FROM detail_gaji dg
            LEFT JOIN keterangan_gaji kg ON dg.no_ket = kg.no
            WHERE dg.no_ref = :no_ref
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':no_ref', $no_ref);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function hitungTotalGaji($no_ref) {
    $query = "
        SELECT dg.nominal, kg.debitcredit
        FROM detail_gaji dg
        LEFT JOIN keterangan_gaji kg ON dg.no_ket = kg.no
        WHERE dg.no_ref = ?
    ";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([$no_ref]);

    $total = 0;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $sign = $row['debitcredit'] === 'credit' ? -1 : 1;
        $total += $sign * floatval($row['nominal']);
    }

    return $total;
    }

    // Ambil 1 slip gaji
    public function getSlipByRef($no_ref) {
        $stmt = $this->conn->prepare("SELECT * FROM slip_gaji WHERE no_ref = ?");
        $stmt->execute([$no_ref]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Ambil detail dengan format no_ket => nominal
    public function getDetailByRef($no_ref) {
        $stmt = $this->conn->prepare("SELECT no_ket, nominal FROM detail_gaji WHERE no_ref = ?");
        $stmt->execute([$no_ref]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = [];
        foreach ($rows as $row) {
            $result[$row['no_ket']] = $row['nominal'];
        }
        return $result;
    }



    // Buat slip gaji
    public function createSlip($no_ref, $tgl, $kode_karyawan, $detail) {
        try {
            $this->conn->beginTransaction();

            $total_gaji = 0;

            // Hitung total berdasarkan debitcredit
            foreach ($detail as $d) {
                $nominal = floatval($d['nominal']);
                $no_ket = $d['no_ket'];

                $cek = $this->conn->prepare("SELECT debitcredit FROM keterangan_gaji WHERE no = ?");
                $cek->execute([$no_ket]);
                $row = $cek->fetch(PDO::FETCH_ASSOC);
                if (!$row) continue;

                $sign = $row['debitcredit'] === 'credit' ? -1 : 1;
                $total_gaji += $sign * $nominal;
            }

            // Insert slip_gaji
            $stmt = $this->conn->prepare("
                INSERT INTO slip_gaji (no_ref, tgl, total_gaji, kode_karyawan)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$no_ref, $tgl, $total_gaji, $kode_karyawan]);

            // Insert detail_gaji
            $stmtDetail = $this->conn->prepare("
                INSERT INTO detail_gaji (no_ref, no_ket, nominal)
                VALUES (?, ?, ?)
            ");
            foreach ($detail as $d) {
                $nominal = floatval($d['nominal']);
                $no_ket = $d['no_ket'];
                if ($nominal > 0) {
                    $stmtDetail->execute([$no_ref, $no_ket, $nominal]);
                }
            }

            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            error_log("Gagal tambah slip gaji: " . $e->getMessage());
            return false;
        }
    }

    public function updateSlip($no_ref, $tgl, $kode_karyawan, $detail) {
    try {
        $this->conn->beginTransaction();

        $total_gaji = 0;

        // Hitung total gaji baru
        foreach ($detail as $d) {
            $nominal = floatval($d['nominal']);
            $no_ket = $d['no_ket'];

            $cek = $this->conn->prepare("SELECT debitcredit FROM keterangan_gaji WHERE no = ?");
            $cek->execute([$no_ket]);
            $row = $cek->fetch(PDO::FETCH_ASSOC);
            if (!$row) continue;

            $sign = $row['debitcredit'] === 'credit' ? -1 : 1;
            $total_gaji += $sign * $nominal;
        }

        // Update slip_gaji
        $stmt = $this->conn->prepare("
            UPDATE slip_gaji 
            SET tgl = ?, total_gaji = ?, kode_karyawan = ?
            WHERE no_ref = ?
        ");
        $stmt->execute([$tgl, $total_gaji, $kode_karyawan, $no_ref]);

        // Hapus detail lama
        $this->conn->prepare("DELETE FROM detail_gaji WHERE no_ref = ?")->execute([$no_ref]);

        // Tambahkan detail baru
        $stmtDetail = $this->conn->prepare("
            INSERT INTO detail_gaji (no_ref, no_ket, nominal)
            VALUES (?, ?, ?)
        ");
        foreach ($detail as $d) {
            $nominal = floatval($d['nominal']);
            $no_ket = $d['no_ket'];
            if ($nominal > 0) {
                $stmtDetail->execute([$no_ref, $no_ket, $nominal]);
            }
        }

        $this->conn->commit();
        return true;
    } catch (PDOException $e) {
        $this->conn->rollBack();
        error_log("Gagal update slip gaji: " . $e->getMessage());
        return false;
    }
}


    // Hapus slip
    public function delete($no_ref) {
        try {
            $this->conn->beginTransaction();
            $this->conn->prepare("DELETE FROM detail_gaji WHERE no_ref = ?")->execute([$no_ref]);
            $this->conn->prepare("DELETE FROM slip_gaji WHERE no_ref = ?")->execute([$no_ref]);
            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function getAllKeteranganGaji() {
        $stmt = $this->conn->prepare("SELECT * FROM keterangan_gaji ORDER BY no ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
