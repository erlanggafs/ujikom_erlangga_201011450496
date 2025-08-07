<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/models/Karyawan.php';
require_once __DIR__ . '/../../app/models/Penggajian.php';

$database = new Database();
$db = $database->connect();

$karyawan_model = new Karyawan($db);
$penggajian_model = new Penggajian($db);

$karyawan_stmt = $karyawan_model->getAllWithPerusahaan();
$karyawan_list = $karyawan_stmt->fetchAll(PDO::FETCH_ASSOC);

$komponen_list = $penggajian_model->getAllKeteranganGaji();

$page_title_action = "Tambah";
$tgl = date('Y-m-d');
$kode_karyawan = '';
$detail = [];
$message = '';
$message_type = '';
$edit_mode = false;
$no_ref = '';

// MODE EDIT: jika ref ada di URL
if (isset($_GET['ref'])) {
    $edit_mode = true;
    $page_title_action = "Edit";
    $no_ref = $_GET['ref'];

    // Ambil data utama slip
    $slip = $penggajian_model->getSlipByRef($no_ref);
    if ($slip) {
        $kode_karyawan = $slip['kode_karyawan'];
        $tgl = $slip['tgl'];
    }

    // Ambil detail nominal berdasarkan no_ket
    $detail = $penggajian_model->getDetailByRef($no_ref); // format: [no_ket => nominal]
}

// Saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_karyawan = $_POST['kode_karyawan'];
    $tgl = $_POST['tgl'];
    $detail_post = $_POST['detail'] ?? [];

    // Ubah format: dari list jadi array indexed by no_ket
    $detail_data = [];
    foreach ($detail_post as $d) {
        $detail_data[] = [
            'no_ket' => $d['no_ket'],
            'nominal' => floatval($d['nominal'])
        ];
    }

    if ($edit_mode) {
        if ($penggajian_model->updateSlip($no_ref, $tgl, $kode_karyawan, $detail_data)) {
            $_SESSION['message'] = "Slip gaji berhasil diperbarui.";
            $_SESSION['message_type'] = "success";
            header('Location: ?page=penggajian');
            exit;
        } else {
            $message = "Gagal memperbarui slip gaji.";
            $message_type = "danger";
        }
    } else {
        $no_ref = uniqid('SG');
        if ($penggajian_model->createSlip($no_ref, $tgl, $kode_karyawan, $detail_data)) {
            $_SESSION['message'] = "Slip gaji berhasil ditambahkan.";
            $_SESSION['message_type'] = "success";
            header('Location: ?page=penggajian');
            exit;
        } else {
            $message = "Gagal menambahkan slip gaji.";
            $message_type = "danger";
        }
    }
}
?>

<!-- HTML Starts -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= $page_title_action ?> Slip Gaji</h1>
</div>

<?php if (!empty($message)): ?>
    <div class="alert alert-<?= $message_type ?>"><?= $message ?></div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Slip Gaji</h6>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="form-group">
                <label>Nama Karyawan</label>
                <select class="form-control" name="kode_karyawan" required>
                    <option value="">-- Pilih Karyawan --</option>
                    <?php foreach ($karyawan_list as $k): ?>
                        <option value="<?= $k['kode_karyawan'] ?>" <?= $kode_karyawan === $k['kode_karyawan'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($k['nama']) ?> (Perusahaan ID: <?= $k['id_perusahaan'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Slip</label>
                <input type="date" class="form-control" name="tgl" value="<?= $tgl ?>" required>
            </div>

            <hr>
            <h5>Komponen Gaji</h5>
            <?php foreach ($komponen_list as $i => $komp): 
                $no_ket = $komp['no'];
                $nilai = isset($detail[$no_ket]) ? $detail[$no_ket] : 0;
            ?>
                <div class="form-group row">
                    <div class="col-md-6">
                        <label><?= $komp['keterangan'] ?> (<?= $komp['debitcredit'] ?>)</label>
                        <input type="hidden" name="detail[<?= $i ?>][no_ket]" value="<?= $no_ket ?>">
                    </div>
                    <div class="col-md-4">
                        <input type="number" class="form-control" name="detail[<?= $i ?>][nominal]" min="0" step="0.01" value="<?= $nilai ?>">
                    </div>
                </div>
            <?php endforeach; ?>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="?page=penggajian" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
