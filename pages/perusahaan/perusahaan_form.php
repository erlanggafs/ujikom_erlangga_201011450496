<?php
// HRIS PT-app/pages/perusahaan_form.php

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../app/models/Perusahaan.php';

$database = new Database();
$db = $database->connect();
$perusahaan_model = new Perusahaan($db);

$page_title_action = "Tambah";
$id = '';
$nama = '';
$alamat = '';
$no_telepon = '';
$email = '';

$message = '';
$message_type = '';

// Cek mode edit
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $page_title_action = "Edit";
    $id = $_GET['id'];
    $perusahaan_data_edit = $perusahaan_model->getById($id);

    if ($perusahaan_data_edit) {
        $nama = $perusahaan_data_edit['nama'];
        $alamat = $perusahaan_data_edit['alamat'];
        $no_telepon = $perusahaan_data_edit['no_telepon'];
        $email = $perusahaan_data_edit['email'];
    } else {
        $_SESSION['message'] = "Data perusahaan tidak ditemukan!";
        $_SESSION['message_type'] = "danger";
        header('Location: ?page=perusahaan');
        exit();
    }
}

// Tangani POST (tambah/edit)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $perusahaan_model->nama = $_POST['nama'];
    $perusahaan_model->alamat = $_POST['alamat'];
    $perusahaan_model->no_telepon = $_POST['no_telepon'];
    $perusahaan_model->email = $_POST['email'];

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // Edit
        $perusahaan_model->id = $_POST['id'];
        if ($perusahaan_model->update()) {
            $_SESSION['message'] = "Data perusahaan berhasil diupdate!";
            $_SESSION['message_type'] = "success";
            header('Location: ?page=perusahaan');
            exit();
        } else {
            $message = "Gagal mengupdate data perusahaan.";
            $message_type = "danger";
        }
    } else {
        // Tambah
        if ($perusahaan_model->create()) {
            $_SESSION['message'] = "Data perusahaan berhasil ditambahkan!";
            $_SESSION['message_type'] = "success";
            header('Location: ?page=perusahaan');
            exit();
        } else {
            $message = "Gagal menambahkan data perusahaan.";
            $message_type = "danger";
        }
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?php echo $page_title_action; ?> Perusahaan</h1>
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
        <h6 class="m-0 font-weight-bold text-primary">Form Data Perusahaan</h6>
    </div>
    <div class="card-body">
        <form action="" method="POST">
            <?php if ($id): ?>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="nama">Nama Perusahaan:</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($nama); ?>" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat:</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($alamat); ?></textarea>
            </div>

            <div class="form-group">
                <label for="no_telepon">No. Telepon:</label>
                <input type="text" class="form-control" id="no_telepon" name="no_telepon" value="<?php echo htmlspecialchars($no_telepon); ?>">
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="?page=perusahaan" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
