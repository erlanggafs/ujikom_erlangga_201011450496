<?php
// HRIS PT-app/pages/transaction.php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/models/Transaction.php';
require_once __DIR__ . '/../../app/models/Sales.php';
require_once __DIR__ . '/../../app/models/Item.php';

$database = new Database();
$db = $database->connect();
$transaction_model = new Transaction($db);

$stmt = $transaction_model->getAll();
$num = $stmt->rowCount();

$message = '';
$message_type = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Rekapitulasi Laporan Transaksi</h1>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/dashboard_stats.php'; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-dark">Daftar Transaksi Detail</h6>
    </div>

    <div class="card-body">
        <!-- FORM CETAK TRANSAKSI PER BULAN -->
        <div class="mb-3">
            <form action="pages/report/cetak_report_bulan.php" method="POST" target="_blank" class="form-inline">
                <label for="bulan" class="mr-2 font-weight-bold">Cetak Transaksi Bulanan:</label>
                <select name="bulan" id="bulan" class="form-control mr-2" required>
                    <option value="">-- Pilih Bulan --</option>
                    <?php
                    for ($m = 1; $m <= 12; $m++) {
                        $val = str_pad($m, 2, '0', STR_PAD_LEFT);
                        echo "<option value=\"$val\">$val</option>";
                    }
                    ?>
                </select>

                <select name="tahun" id="tahun" class="form-control mr-2" required>
                    <option value="">-- Pilih Tahun --</option>
                    <?php
                    $tahunSekarang = date('Y');
                    for ($y = $tahunSekarang; $y >= $tahunSekarang - 5; $y--) {
                        echo "<option value=\"$y\">$y</option>";
                    }
                    ?>
                </select>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-file-pdf"></i> Cetak Bulanan
                </button>
            </form>
        </div>

        <!-- TABEL TRANSAKSI -->
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Sales ID</th>
                        <th>Nama Customer</th>
                        <th>DO Number</th>
                        <th>Tanggal Sales</th>
                        <th>Nama Item</th>
                        <th>UOM</th>
                        <th>Qty</th>
                        <th>Harga Satuan</th>
                        <th>Amount</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if ($num > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($id_transaction); ?></td>
                                <td><?php echo htmlspecialchars($id_sales); ?></td>
                                <td><?php echo htmlspecialchars($nama_customer); ?></td>
                                <td><?php echo htmlspecialchars($do_number); ?></td>
                                <td><?php echo htmlspecialchars($tgl_sales); ?></td>
                                <td><?php echo htmlspecialchars($nama_item); ?></td>
                                <td><?php echo htmlspecialchars($uom); ?></td>
                                <td><?php echo htmlspecialchars($quantity); ?></td>
                                <td><?php echo number_format($price, 0, ',', '.'); ?></td>
                                <td><?php echo number_format($amount, 0, ',', '.'); ?></td>
                                <td>
                                    <a href="pages/report/cetak_report_satu.php?id=<?php echo $id_sales; ?>" target="_blank" class="btn btn-info btn-sm">
                                        <i class="fas fa-print"></i> Print
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="12" class="text-center">Tidak ada data transaksi.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
