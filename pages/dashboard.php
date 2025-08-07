<?php
// pages/dashboard.php untuk DB HRIS PT GAJI (versi fix sesuai struktur db_HRIS PT_gaji.sql)

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->connect();

// Total Karyawan
$stmt_karyawan = $db->query("SELECT COUNT(*) as total FROM karyawan");
$total_karyawan = $stmt_karyawan->fetch()['total'];

// Total Slip Gaji
$stmt_slip = $db->query("SELECT COUNT(*) as total FROM slip_gaji");
$total_slip = $stmt_slip->fetch()['total'];

// Total Gaji Dibayarkan: SUM detail_gaji.nominal yang debit
$stmt_gaji = $db->query("
  SELECT SUM(nominal) as total 
  FROM detail_gaji dg
  JOIN keterangan_gaji kg ON dg.no_ket = kg.no
  WHERE kg.debitcredit = 'debit'
");
$total_gaji = $stmt_gaji->fetch()['total'] ?? 0;
$total_gaji_formatted = 'Rp ' . number_format($total_gaji, 0, ',', '.');
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Dashboard HRIS PT Erlangs</h1>
</div>

<div class="row">

  <!-- Total Karyawan -->
  <div class="col-xl-4 col-md-6 mb-4">
    <div class="card border-left-primary shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Karyawan</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo htmlspecialchars($total_karyawan); ?></div>
          </div>
          <div class="col-auto">
            <i class="fas fa-users fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Total Slip Gaji -->
  <div class="col-xl-4 col-md-6 mb-4">
    <div class="card border-left-success shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Slip Gaji</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo htmlspecialchars($total_slip); ?></div>
          </div>
          <div class="col-auto">
            <i class="fas fa-file-invoice-dollar fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Total Gaji Dibayarkan -->
  <div class="col-xl-4 col-md-6 mb-4">
    <div class="card border-left-warning shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Gaji Dibayarkan</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_gaji_formatted; ?></div>
          </div>
          <div class="col-auto">
            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
