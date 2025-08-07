<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cetak Data Karyawan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        .container {
            width: 90%;
            margin: auto;
        }
        h3, h4 {
            text-align: center;
            margin-bottom: 5px;
        }
        p.address {
            text-align: center;
            margin: 0;
        }
        hr {
            margin: 20px 0;
        }
        table.manual-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table.manual-table th,
        table.manual-table td {
            border: 1px solid black;
            padding: 8px;
            vertical-align: middle;
        }
        table.manual-table th {
            background-color: #f2f2f2;
        }
        .text-end {
            text-align: right;
        }
        .text-left {
            text-align: left;
        }
        .signature {
            margin-top: 50px;
            text-align: right;
        }
    </style>
</head>  
<body onload="print()">

<?php
require_once __DIR__ . '/../../config/database.php';

try {
    $database = new Database();
    $conn = $database->connect();

    // Ambil kode dari parameter GET
    $kode_karyawan = $_GET['kode_karyawan'] ?? null;

    if (!$kode_karyawan) {
        throw new Exception("❌ Parameter kode karyawan tidak ditemukan di URL.");
    }

    // DEBUG:
    // echo "Kode diterima: $kode_karyawan<br>";

    // Query data karyawan
    $sql = "SELECT k.*, p.nama AS nama_perusahaan
        FROM karyawan k
        JOIN perusahaan p ON k.id_perusahaan = p.id
        WHERE k.kode_karyawan = :kode";

    $stmt = $conn->prepare($sql);
    $stmt->execute(['kode' => $kode_karyawan]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        throw new Exception("❌ Data karyawan dengan kode <strong>$kode_karyawan</strong> tidak ditemukan di database.");
    }

} catch (Exception $e) {
    echo "<div style='color:red; font-family:monospace; padding:20px;'>" . $e->getMessage() . "</div>";
    exit;
}
?>

<div class="container">
    <h3>Data Karyawan</h3>
    <h4>HRIS PT Erlangs</h4>
    <p class="address">Jalan Surya Kencana No. 1, Pamulang</p>
    <p class="address">Kota Tangerang Selatan, Provinsi Banten</p>
    <hr>

    <h4>IDENTITAS KARYAWAN</h4>
    <table>
        <tbody>
            <tr>
                <td width="200">Kode Karyawan</td>
                <td>: <?= htmlspecialchars($data['kode_karyawan']) ?></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>: <?= htmlspecialchars($data['nama']) ?></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>: <?= htmlspecialchars($data['alamat']) ?></td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>: <?= htmlspecialchars($data['jabatan']) ?></td>
            </tr>
            <tr>
                <td>No. Telepon</td>
                <td>: <?= htmlspecialchars($data['no_telp']) ?></td>
            </tr>
            <tr>
                <td>Email</td>
                <td>: <?= htmlspecialchars($data['email']) ?></td>
            </tr>
            <tr>
                <td>No. Rekening</td>
                <td>: <?= htmlspecialchars($data['no_rekening']) ?></td>
            </tr>
            <tr>
                <td>Bank</td>
                <td>: <?= htmlspecialchars($data['rek_bank']) ?></td>
            </tr>
            <tr>
                <td>Perusahaan</td>
                <td>: <?= htmlspecialchars($data['nama_perusahaan']) ?></td>
            </tr>

        </tbody>
    </table>

    <div class="signature">
        <p>Pamulang, <?= date("d-m-Y") ?></p>
        <p><u>Disetujui oleh:</u></p>
        <br><br><br>
        <p><u><strong>Erlangga Firmansyah</strong></u></p>
        <p>Kepala HRIS PT</p>
    </div>
</div>

</body>
</html>
