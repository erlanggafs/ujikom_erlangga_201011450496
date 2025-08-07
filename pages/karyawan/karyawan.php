<?php
// HRIS PT-app/pages/karyawan.php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/models/Karyawan.php';

$database = new Database();
$db = $database->connect();
$karyawan_model = new Karyawan($db);

// Ambil semua data
$stmt = $karyawan_model->getAllWithPerusahaan();
$num = $stmt->rowCount();

$message = '';
$message_type = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['message'], $_SESSION['message_type']);
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Karyawan</h1>
    <a href="?page=karyawan&action=add" class="d-none d-sm-inline-block btn btn-sm btn-dark shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Data Karyawan
    </a>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-dark">Daftar Karyawan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>No Telp</th>
                        <th>Email</th>
                        <th>Rekening</th>
                        <th>Bank</th>
                        <th>Nama Perusahaan</th>
                        <th style="width: 180px;">Aksi</th>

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
                                <td><?php echo htmlspecialchars($kode_karyawan); ?></td>
                                <td><?php echo htmlspecialchars($nama); ?></td>
                                <td><?php echo htmlspecialchars($jabatan); ?></td>
                                <td><?php echo htmlspecialchars($no_telp); ?></td>
                                <td><?php echo htmlspecialchars($email); ?></td>
                                <td><?php echo htmlspecialchars($no_rekening); ?></td>
                                <td><?php echo htmlspecialchars($rek_bank); ?></td>
                                <td><?php echo htmlspecialchars($nama_perusahaan); ?></td>
                                <td style="width: 220px; white-space: nowrap;">
                                    <a href="?page=karyawan&action=edit&kode_karyawan=<?php echo urlencode($kode_karyawan); ?>" class="btn btn-warning btn-sm" style="margin-right: 5px;">Edit</a>
                                    <a href="?page=karyawan&action=delete&kode_karyawan=<?php echo urlencode($kode_karyawan); ?>" class="btn btn-danger btn-sm" style="margin-right: 5px;" onclick="return confirm('Yakin ingin hapus data ini?')">Hapus</a>
                                    <a href="pages/karyawan/cetak_karyawan_satu.php?kode_karyawan=<?php echo urlencode($kode_karyawan); ?>" class="btn btn-info btn-sm" target="_blank">
                                        <i class="fas fa-print"></i> Print
                                    </a>
                                </td>

                            </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="10" class="text-center">Tidak ada data karyawan.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
