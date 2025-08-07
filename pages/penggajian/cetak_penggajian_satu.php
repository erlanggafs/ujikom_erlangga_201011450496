<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/models/Penggajian.php';

if (!isset($_GET['ref'])) {
    die('❌ Parameter "ref" tidak ditemukan.');
}

$database = new Database();
$db = $database->connect();
$penggajian_model = new Penggajian($db);

$no_ref = $_GET['ref'];
$detail = $penggajian_model->getDetail($no_ref);

// Ambil info header
$query = $db->prepare("
    SELECT sg.no_ref, sg.tgl, sg.kode_karyawan, 
           k.nama AS nama_karyawan, 
           k.jabatan AS jabatan_karyawan,
           p.nama AS nama_perusahaan
    FROM slip_gaji sg
    LEFT JOIN karyawan k ON sg.kode_karyawan = k.kode_karyawan
    LEFT JOIN perusahaan p ON k.id_perusahaan = p.id
    WHERE sg.no_ref = ?
");


$query->execute([$no_ref]);
$slip = $query->fetch(PDO::FETCH_ASSOC);

if (!$slip) {
    die("❌ Slip gaji tidak ditemukan.");
}

$total_debit = 0;
$total_credit = 0;

foreach ($detail as $d) {
    $nominal = floatval($d['nominal']);
    if ($d['debitcredit'] === 'debit') $total_debit += $nominal;
    if ($d['debitcredit'] === 'credit') $total_credit += $nominal;
}

$total_gaji = $total_debit - $total_credit;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Slip Gaji - <?= htmlspecialchars($slip['no_ref']) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 30px;
        }
        h2, h4 {
            text-align: center;
            margin: 0;
        }
        .info {
            margin-top: 30px;
        }
        .info p {
            margin: 4px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        tfoot th {
            text-align: right;
        }
        .signature {
            margin-top: 50px;
            text-align: right;
        }
    </style>
</head>
<body onload="window.print()">

    <h2>SLIP GAJI KARYAWAN</h2>
    

    <div class="info">
        <p><strong>No Referensi:</strong> <?= htmlspecialchars($slip['no_ref']) ?></p>
        <p><strong>Nama Karyawan:</strong> <?= htmlspecialchars($slip['nama_karyawan']) ?></p>
        <p><strong>Perusahaan:</strong> <?= htmlspecialchars($slip['nama_perusahaan'] ?? '-') ?></p>
        <p><strong>Jabatan:</strong> <?= htmlspecialchars($slip['jabatan_karyawan'] ?? '-') ?></p>
        <p><strong>Tanggal:</strong> <?= htmlspecialchars($slip['tgl']) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Keterangan</th>
                <th>Jenis</th>
                <th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($detail): $no = 1; foreach ($detail as $d): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['keterangan']) ?></td>
                    <td><?= ucfirst($d['debitcredit']) ?></td>
                    <td><?= number_format($d['nominal'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="4" style="text-align:center;">Tidak ada rincian.</td></tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Total Debit</th>
                <th><?= number_format($total_debit, 0, ',', '.') ?></th>
            </tr>
            <tr>
                <th colspan="3">Total Credit</th>
                <th><?= number_format($total_credit, 0, ',', '.') ?></th>
            </tr>
            <tr>
                <th colspan="3">Total Gaji Bersih</th>
                <th><?= number_format($total_gaji, 0, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="signature">
        <p>Pamulang, <?= date("d-m-Y") ?></p>
        <br><br>
        <p><strong><u>Erlangga Firmansyah</u></strong><br>Kepala HRD</p>
    </div>

</body>
</html>
