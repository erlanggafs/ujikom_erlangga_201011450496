<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/models/Penggajian.php';

$database = new Database();
$db = $database->connect();
$penggajian_model = new Penggajian($db);

$slips = $penggajian_model->getAll();
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Slip Gaji</h1>
    <a href="?page=penggajian&action=add" class="btn btn-sm btn-dark">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Slip Gaji
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-dark">Daftar Slip Gaji</h6></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Referensi</th>
                        <th>Nama Karyawan</th>
                        <th>Tanggal</th>
                        <th>Total Gaji</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($slips): $no = 1; foreach ($slips as $s): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $s['no_ref'] ?></td>
                            <td><?= $s['nama_karyawan'] ?></td>
                            <td><?= $s['tgl'] ?></td>
                            <td><?= number_format($penggajian_model->hitungTotalGaji($s['no_ref']), 0, ',', '.') ?></td>


                            <td>
                                <a href="?page=penggajian&action=penggajian_detail&ref=<?= $s['no_ref'] ?>" class="btn btn-info btn-sm">Detail</a>
                                 <a href="?page=penggajian&action=edit&ref=<?= $s['no_ref'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="?page=penggajian&action=delete&ref=<?= $s['no_ref'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                                <button class="btn btn-info btn-sm"
                                 <button class="btn btn-info btn-sm"
                                        onclick="window.open('pages/penggajian/cetak_penggajian_satu.php?ref=<?= urlencode($s['no_ref']) ?>', '_blank')">
                                    <i class="fas fa-print"></i> Print
                                </button>

                            </td>   
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="6" class="text-center">Belum ada data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
