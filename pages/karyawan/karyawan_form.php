<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/models/Karyawan.php';

$database = new Database();
$db = $database->connect();
$karyawan_model = new Karyawan($db);

// Ambil daftar perusahaan untuk dropdown
$stmt_perusahaan = $db->query("SELECT id, nama FROM perusahaan ORDER BY nama ASC");
$perusahaan_list = $stmt_perusahaan->fetchAll(PDO::FETCH_ASSOC);

$page_title_action = "Tambah";
$kode_karyawan = '';
$nama = '';
$alamat = '';
$jabatan = '';
$no_telp = '';
$email = '';
$no_rekening = '';
$rek_bank = '';
$id_perusahaan = '';

$message = '';
$message_type = '';

// Mode Edit
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['kode_karyawan'])) {
    $page_title_action = "Edit";
    $kode_karyawan = $_GET['kode_karyawan'];
    $karyawan_data = $karyawan_model->getById($kode_karyawan);

    if ($karyawan_data) {
        $nama = $karyawan_data['nama'];
        $alamat = $karyawan_data['alamat'];
        $jabatan = $karyawan_data['jabatan'];
        $no_telp = $karyawan_data['no_telp'];
        $email = $karyawan_data['email'];
        $no_rekening = $karyawan_data['no_rekening'];
        $rek_bank = $karyawan_data['rek_bank'];
        $id_perusahaan = $karyawan_data['id_perusahaan'];
    } else {
        $_SESSION['message'] = "Karyawan tidak ditemukan!";
        $_SESSION['message_type'] = "danger";
        header('Location: ?page=karyawan');
        exit();
    }
}

// Handle POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $karyawan_model->kode_karyawan = $_POST['kode_karyawan'];
    $karyawan_model->nama = $_POST['nama'];
    $karyawan_model->alamat = $_POST['alamat'];
    $karyawan_model->jabatan = $_POST['jabatan'];
    $karyawan_model->no_telp = $_POST['no_telp'];
    $karyawan_model->email = $_POST['email'];
    $karyawan_model->no_rekening = $_POST['no_rekening'];
    $karyawan_model->rek_bank = $_POST['rek_bank'];
    $karyawan_model->id_perusahaan = $_POST['id_perusahaan'];

    // Validasi id_perusahaan ada di database
    $cek = $db->prepare("SELECT COUNT(*) FROM perusahaan WHERE id = :id");
    $cek->execute([':id' => $_POST['id_perusahaan']]);

    if ($cek->fetchColumn() == 0) {
        $message = "Perusahaan dengan ID tersebut tidak ditemukan!";
        $message_type = "danger";
    } else {
        if (isset($_POST['edit_mode']) && $_POST['edit_mode'] == '1') {
            if ($karyawan_model->update()) {
                $_SESSION['message'] = "Data karyawan berhasil diperbarui!";
                $_SESSION['message_type'] = "success";
                header('Location: ?page=karyawan');
                exit();
            } else {
                $message = "Gagal mengupdate data karyawan.";
                $message_type = "danger";
            }
        } else {
            if ($karyawan_model->create()) {
                $_SESSION['message'] = "Data karyawan berhasil ditambahkan!";
                $_SESSION['message_type'] = "success";
                header('Location: ?page=karyawan');
                exit();
            } else {
                $message = "Gagal menambahkan data karyawan.";
                $message_type = "danger";
            }
        }
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?php echo $page_title_action; ?> Karyawan</h1>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<form method="POST">
    <?php if ($page_title_action == 'Edit'): ?>
        <input type="hidden" name="edit_mode" value="1">
        <input type="hidden" name="kode_karyawan" value="<?php echo htmlspecialchars($kode_karyawan); ?>">
    <?php endif; ?>

    <?php if ($page_title_action == 'Tambah'): ?>
        <div class="form-group">
            <label>Kode Karyawan</label>
            <input type="text" name="kode_karyawan" class="form-control" required value="<?php echo htmlspecialchars($kode_karyawan); ?>">
        </div>
    <?php endif; ?>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required value="<?php echo htmlspecialchars($nama); ?>">
    </div>

    <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" required><?php echo htmlspecialchars($alamat); ?></textarea>
    </div>

    <div class="form-group">
        <label>Jabatan</label>
        <input type="text" name="jabatan" class="form-control" required value="<?php echo htmlspecialchars($jabatan); ?>">
    </div>

    <div class="form-group">
        <label>No Telepon</label>
        <input type="text" name="no_telp" class="form-control" required value="<?php echo htmlspecialchars($no_telp); ?>">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($email); ?>">
    </div>

    <div class="form-group">
        <label>No Rekening</label>
        <input type="text" name="no_rekening" class="form-control" required value="<?php echo htmlspecialchars($no_rekening); ?>">
    </div>

    <div class="form-group">
        <label>Bank</label>
        <input type="text" name="rek_bank" class="form-control" required value="<?php echo htmlspecialchars($rek_bank); ?>">
    </div>

    <div class="form-group">
        <label>Perusahaan</label>
        <select name="id_perusahaan" class="form-control" required>
            <option value="">-- Pilih Perusahaan --</option>
            <?php foreach ($perusahaan_list as $perusahaan): ?>
                <option value="<?php echo $perusahaan['id']; ?>" 
                    <?php if ($id_perusahaan == $perusahaan['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($perusahaan['nama']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary"><?php echo $page_title_action; ?> Data</button>
    <a href="?page=karyawan" class="btn btn-secondary">Kembali</a>
</form>
