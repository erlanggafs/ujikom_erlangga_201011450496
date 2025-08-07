<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Transaksi Bulanan</title>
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

$database = new Database();
$conn = $database->connect();

// Ambil bulan dan tahun dari form
$bulan = isset($_POST['bulan']) ? (int) $_POST['bulan'] : date('m');
$tahun = isset($_POST['tahun']) ? (int) $_POST['tahun'] : date('Y');

// Ambil data transaksi berdasarkan bulan & tahun
$sql = "SELECT t.id_transaction, s.id_sales, c.nama_customer, i.nama_item, i.uom, t.quantity, t.price, t.amount, t.created_at
        FROM transaction t
        INNER JOIN sales s ON t.id_sales = s.id_sales
        INNER JOIN customer c ON s.id_customer = c.id_customer
        INNER JOIN item i ON t.id_item = i.id_item
        WHERE MONTH(t.created_at) = :bulan AND YEAR(t.created_at) = :tahun
        ORDER BY t.created_at ASC";

$stmt = $conn->prepare($sql);
$stmt->execute([
    'bulan' => $bulan,
    'tahun' => $tahun
]);

$transaksi = $stmt->fetchAll();
?>

<div class="container">
    <h3>Laporan Transaksi Bulanan</h3>
    <h4>HRIS PT Erlangs</h4>
    <p class="address">Jalan Surya Kencana No. 1, Pamulang</p>
    <p class="address">Kota Tangerang Selatan, Provinsi Banten</p>
    <hr>

    <h4>Periode: <?= date("F Y", mktime(0, 0, 0, $bulan, 1, $tahun)) ?></h4>

    <table class="manual-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 20%;">Customer</th>
                <th style="width: 25%;">Nama Item</th>
                <th style="width: 10%;">UOM</th>
                <th style="width: 10%;">Qty</th>
                <th style="width: 15%;">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total = 0;
            foreach ($transaksi as $row):
                $total += $row['amount'];
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
                <td class="text-left"><?= htmlspecialchars($row['nama_customer']) ?></td>
                <td class="text-left"><?= htmlspecialchars($row['nama_item']) ?></td>
                <td><?= htmlspecialchars($row['uom']) ?></td>
                <td><?= $row['quantity'] ?></td>
                <td class="text-end"><?= number_format($row['amount'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="6" class="text-end"><strong>Total</strong></td>
                <td class="text-end"><strong><?= number_format($total, 0, ',', '.') ?></strong></td>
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
