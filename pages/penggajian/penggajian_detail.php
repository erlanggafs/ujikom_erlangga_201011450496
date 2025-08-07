<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/models/Penggajian.php';

if (!isset($_GET['ref'])) {
    die('Parameter "ref" tidak ditemukan.');
}

$database = new Database();
$db = $database->connect();
$penggajian_model = new Penggajian($db);

$no_ref = $_GET['ref'];
$detail = $penggajian_model->getDetail($no_ref);

// Ambil info header
$query = $db->prepare("
    SELECT sg.no_ref, sg.tgl, sg.kode_karyawan, k.nama AS nama_karyawan
    FROM slip_gaji sg
    LEFT JOIN karyawan k ON sg.kode_karyawan = k.kode_karyawan
    WHERE sg.no_ref = ?
");
$query->execute([$no_ref]);
$slip = $query->fetch(PDO::FETCH_ASSOC);

// Hitung total debit dan credit
$total_debit = 0;
$total_credit = 0;

foreach ($detail as $d) {
    $nominal = floatval($d['nominal']);
    if ($d['debitcredit'] === 'debit') {
        $total_debit += $nominal;
    } elseif ($d['debitcredit'] === 'credit') {
        $total_credit += $nominal;
    }
}

$total_gaji = $total_debit - $total_credit;
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Detail Slip Gaji</h1>
    <a href="?page=penggajian" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left fa-sm"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-dark">Rincian Slip Gaji</h6></div>
    <div class="card-body">
        <p><strong>No Referensi:</strong> <?= $slip['no_ref'] ?></p>
        <p><strong>Nama Karyawan:</strong> <?= $slip['nama_karyawan'] ?></p>
        <p><strong>Tanggal:</strong> <?= $slip['tgl'] ?></p>

        <div class="table-responsive mt-4">
            <table class="table table-bordered">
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
                            <td><?= $d['keterangan'] ?></td>
                            <td><?= ucfirst($d['debitcredit']) ?></td>
                            <td><?= number_format($d['nominal'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="4" class="text-center">Tidak ada data.</td></tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-right">Total Debit</th>
                        <th><?= number_format($total_debit, 0, ',', '.') ?></th>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-right">Total Credit</th>
                        <th><?= number_format($total_credit, 0, ',', '.') ?></th>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-right">Total Gaji Bersih</th>
                        <th><?= number_format($total_gaji, 0, ',', '.') ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
