<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cetak Data Transaksi</title>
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
require_once __DIR__ . '/../../app/models/Transaction.php';
require_once __DIR__ . '/../../app/models/Sales.php';
require_once __DIR__ . '/../../app/models/Item.php';

$database = new Database();
$conn = $database->connect();

$id = $_GET['id'] ?? null;
if (!$id) die("ID tidak ditemukan.");

// Ambil data sales dan customer
$sql_sales = "SELECT s.*, c.nama_customer 
              FROM sales s
              INNER JOIN customer c ON s.id_customer = c.id_customer
              WHERE s.id_sales = :id";
$stmt_sales = $conn->prepare($sql_sales);
$stmt_sales->execute(['id' => $id]);
$data = $stmt_sales->fetch();
if (!$data) die("Data sales tidak ditemukan.");

// Ambil data transaksi
$sql_trans = "SELECT t.id_transaction, i.nama_item, i.uom, t.quantity, t.price, t.amount
              FROM transaction t
              INNER JOIN item i ON t.id_item = i.id_item
              WHERE t.id_sales = :id";
$stmt_trans = $conn->prepare($sql_trans);
$stmt_trans->execute(['id' => $id]);
$transaksi = $stmt_trans->fetchAll();
?>

<div class="container">
    <h3>Receiving Inspection Report</h3>
    <h4>HRIS PT Erlangs</h4>
    <p class="address">Jalan Surya Kencana No. 1, Pamulang</p>
    <p class="address">Kota Tangerang Selatan, Provinsi Banten</p>
    <hr>

    <h4>DATA SALES</h4>
    <table >
        <tbody>
            <tr>
                <td width="200">ID Sales</td>
                <td>: <?= htmlspecialchars($data['id_sales']) ?></td>
            </tr>
            <tr>
                <td>Tanggal Sales</td>
                <td>: <?= date('d-m-Y', strtotime($data['tgl_sales'])) ?></td>
            </tr>
            <tr>
                <td>ID Customer</td>
                <td>: <?= htmlspecialchars($data['id_customer']) ?> - <?= htmlspecialchars($data['nama_customer']) ?></td>
            </tr>
            <tr>
                <td>DO Number</td>
                <td>: <?= htmlspecialchars($data['do_number']) ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>: <?= htmlspecialchars($data['status']) ?></td>
            </tr>
        </tbody>
    </table>

    <h4>DETAIL TRANSAKSI</h4>
    <table class="manual-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 35%;">Nama Item</th>
                <th style="width: 10%;">UOM</th>
                <th style="width: 10%;">Qty</th>
                <th style="width: 20%;">Harga</th>
                <th style="width: 20%;">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total = 0;
            foreach ($transaksi as $trans):
                $total += $trans['amount'];
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td class="text-left"><?= htmlspecialchars($trans['nama_item']) ?></td>
                <td><?= htmlspecialchars($trans['uom']) ?></td>
                <td><?= $trans['quantity'] ?></td>
                <td class="text-end"><?= number_format($trans['price'], 0, ',', '.') ?></td>
                <td class="text-end"><?= number_format($trans['amount'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="5" class="text-end"><strong>Total</strong></td>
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
