<?php
// HRIS PT-app/index.php

session_start(); 

// (Opsional) Definisikan base URL
// http://localhost/HRIS PT-app/
$base_url = 'http://' . $_SERVER['HTTP_HOST'] . str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    // Jika belum login, arahkan ke halaman login
    header('Location: auth/login.php');
    exit();
}

// Ambil data user dari session
$user_id = $_SESSION['user_id'];
$nama_user = $_SESSION['nama_user']; // <--- Tambahkan baris ini
// $level = $_SESSION['level'];       // <--- Tambahkan baris ini

// (Opsional) Definisikan base URL
// Ini akan menjadi URL dasar aplikasi Anda, misal: http://localhost/HRIS PT-app/
$base_url = 'http://' . $_SERVER['HTTP_HOST'] . str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);

// Set variabel untuk active menu sidebar
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$current_page = $page;
$page_title = 'HRIS PT Erlangs - Dashboard'; // Default title, akan diubah di switch

ob_start(); // Mulai output buffering

switch ($page) {
    case 'dashboard':
        include 'pages/dashboard.php';
        $page_title = 'HRIS PT Erlangs - Dashboard';
        break;

    case 'perusahaan': // <<< PASTIKAN BLOK INI ADA DAN SESUAI
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    
    if ($action == 'add' || $action == 'edit') {
        include 'pages/perusahaan/perusahaan_form.php';
        $page_title = ($action == 'add') ? 'Tambah Perusahaan' : 'Edit Perusahaan';
    
    } elseif ($action == 'delete') {
        // Logika hapus perusahaan
        require_once __DIR__ . '/config/database.php';
        require_once __DIR__ . '/app/models/Perusahaan.php';

        $database = new Database();
        $db = $database->connect();
        $perusahaan_model = new Perusahaan($db);

        // Pastikan ID ada dan valid
        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            $perusahaan_model->id = $_GET['id'];
            if ($perusahaan_model->delete()) {
                $_SESSION['message'] = "Data perusahaan berhasil dihapus.";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Gagal menghapus data perusahaan.";
                $_SESSION['message_type'] = "danger";
            }
        } else {
            $_SESSION['message'] = "ID perusahaan tidak valid.";
            $_SESSION['message_type'] = "danger";
        }
        header('Location: ?page=perusahaan');
        exit();
    
    } else {
        include 'pages/perusahaan/perusahaan.php';
        $page_title = 'HRIS PT Erlangs - Perusahaan';
    }
    break;

   case 'karyawan': // <<< PASTIKAN BLOK INI ADA DAN SESUAI
    $action = isset($_GET['action']) ? $_GET['action'] : '';

    if ($action == 'add' || $action == 'edit') {
        include 'pages/karyawan/karyawan_form.php';
        $page_title = ($action == 'add') ? 'Tambah Karyawan' : 'Edit Karyawan';

    } elseif ($action == 'delete') {
        // Logika hapus karyawan
        require_once __DIR__ . '/config/database.php';
        require_once __DIR__ . '/app/models/Karyawan.php';

        $database = new Database();
        $db = $database->connect();
        $karyawan_model = new Karyawan($db);

        // Pastikan ID ada dan valid
        if (isset($_GET['kode_karyawan']) && !empty($_GET['kode_karyawan'])) {
        $karyawan_model->kode_karyawan = $_GET['kode_karyawan'];
// Asumsikan 'id' adalah primary key di tabel karyawan
            if ($karyawan_model->delete()) {
                $_SESSION['message'] = "Data karyawan berhasil dihapus.";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Gagal menghapus data karyawan.";
                $_SESSION['message_type'] = "danger";
            }
        } else {
            $_SESSION['message'] = "ID karyawan tidak valid.";
            $_SESSION['message_type'] = "danger";
        }
        header('Location: ?page=karyawan');
        exit();

    } else {
        include 'pages/karyawan/karyawan.php';
        $page_title = 'HRIS PT Erlangs - Karyawan';
    }
    break;



    
    case 'penggajian': // <<< BLOK PENGGAJIAN BARU
    $action = isset($_GET['action']) ? $_GET['action'] : '';

    if ($action == 'add' || $action == 'edit') {
        include 'pages/penggajian/penggajian_form.php'; // Ganti ke form penggajian
        $page_title = ($action == 'add') ? 'Tambah Slip Gaji' : 'Edit Slip Gaji';

     } elseif ($action == 'penggajian_detail') {
        include 'pages/penggajian/penggajian_detail.php';
        $page_title = 'Detail Slip Gaji';

    } elseif ($action == 'delete') {
        // Logika hapus slip gaji
        require_once __DIR__ . '/config/database.php';
        require_once __DIR__ . '/app/models/Penggajian.php';

        $database = new Database();
        $db = $database->connect();
        $penggajian_model = new Penggajian($db);

        if (isset($_GET['ref'])) {
            $no_ref = $_GET['ref'];
            if ($penggajian_model->delete($no_ref)) {
                $_SESSION['message'] = "Slip gaji berhasil dihapus.";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Gagal menghapus slip gaji.";
                $_SESSION['message_type'] = "danger";
            }
        } else {
            $_SESSION['message'] = "No Referensi tidak valid.";
            $_SESSION['message_type'] = "danger";
        }

        header('Location: ?page=penggajian'); // Redirect kembali ke daftar slip
        exit();

    } else {
        include 'pages/penggajian/penggajian.php'; // Ganti ke halaman daftar penggajian
        $page_title = 'HRIS PT Erlangs - Penggajian Karyawan';
    }

    break;

    case 'petugas': // <<< TAMBAHKAN BLOK INI
        $action = isset($_GET['action']) ? $_GET['action'] : '';
        if ($action == 'add' || $action == 'edit') {
            include 'pages/petugas/petugas_form.php';
            $page_title = ($action == 'add') ? 'Tambah Petugas' : 'Edit Petugas';
        } elseif ($action == 'delete') {
            // Logika hapus petugas
            require_once __DIR__ . '/config/database.php';
            require_once __DIR__ . '/app/models/user.php';
            $database = new Database();
            $db = $database->connect();
            $user_model = new User($db);

            // Pastikan ID ada dan valid
            if (isset($_GET['id']) && is_numeric($_GET['id'])) {
                $user_model->id_user = $_GET['id'];
                if ($user_model->delete()) {
                    $_SESSION['message'] = "Petugas berhasil dihapus.";
                    $_SESSION['message_type'] = "success";
                } else {
                    $_SESSION['message'] = "Gagal menghapus petugas. Pastikan tidak ada data terkait.";
                    $_SESSION['message_type'] = "danger";
                }
            } else {
                $_SESSION['message'] = "ID Petugas tidak valid.";
                $_SESSION['message_type'] = "danger";
            }
            header('Location: ?page=petugas'); // Redirect kembali ke daftar petugas
            exit();
        } else {
            include 'pages/petugas/petugas.php';
            $page_title = 'HRIS PT Erlangs - Petugas';
        }
        break;
    case 'report':
        include 'pages/report/report.php';
        $page_title = 'HRIS PT Erlangs - Laporan Transaksi';
        break;

    default:
        include 'pages/dashboard.php';
        $page_title = 'HRIS PT Erlangs - Dashboard';
        break;
}

$content = ob_get_clean();

// Load layout utama
include 'includes/header.php';
?>

<div id="wrapper">

    <?php include 'includes/sidebar.php'; ?>

    <div id="content-wrapper" class="d-flex flex-column">

        <div id="content">

            <?php include 'includes/topbar.php'; ?>

            <div class="container-fluid">
                <?php echo $content; ?>
            </div>
            </div>
        <?php include 'includes/footer.php'; ?>

    </div>
    </div>
<?php include 'includes/scripts.php'; ?>